<?php

namespace Core\ORM\Traits;

use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\RelationshipAttribute;
use Core\ORM\Model;
use ReflectionAttribute;
use ReflectionException;
use ReflectionNamedType;
use ReflectionMethod;

/**
 * Reads relationship methods marked with #[HasChildren] or #[BelongsTo], and eager-loads them for many models at once.
 */
trait ResolvesRelationships
{
    /**
     * Related models already looked up, keyed by relationship method name, so each relationship is queried once.
     * Filled either by the first call of the method, or by {@see self::loadEagerly()}.
     *
     * @var array<string, Model|Model[]|null>
     */
    private array $lookedUpRelations = [];

    /**
     * Reads a relationship. Meant to be returned from a relationship method:
     * ```
     * #[BelongsTo(User::class, 'user_id')]
     * public function user(): ?User { return $this->getRelated('user'); }
     *
     * #[HasChildren(Post::class, 'user_id')]
     * public function posts(): array { return $this->getRelated('posts'); }
     * ```
     *
     * The method's return type says whether it gives one model (`?User`) or many (`array`).
     *
     * @param string $relationshipName Name of the relationship method.
     *
     * @return Model|Model[]|null One model or null, or an array of models that may be empty.
     *
     * @throws ORMException
     */
    protected function getRelated(string $relationshipName): mixed
    {
        // Already looked up, or filled by loadEagerly().
        if(array_key_exists($relationshipName, $this->lookedUpRelations)) {
            return $this->lookedUpRelations[$relationshipName];
        }

        static $debug_counter = 0;
        App::log()->debug("Lazy-load #{$debug_counter} for {$relationshipName}");
        $debug_counter++;


        $relation = static::relationship($relationshipName);
        $isMany = static::isManyRelationship($relationshipName);
        $related = $relation->relatedModel;
        $key = $relation->foreignKey;

        if($relation instanceof BelongsTo) {
            if($isMany) {
                throw new ORMException(static::class . "::$relationshipName() belongs to one model, make it return ?$related.");
            }

            // This model holds the key, ex. posts.user_id -> users.id
            $result = $related::find($this->{$key});
        }
        else {
            // The related models hold the key, ex. users.id <- posts.user_id
            $models = $related::select(
                where: "{$key} = ?",
                limit: $isMany ? null : 1,
                bindings: [$this->id]
            );
            $result = $isMany ? $models : ($models[0] ?? null);
        }

        $this->lookedUpRelations[$relationshipName] = $result;
        return $result;
    }

    /**
     * Loads relationships eagerly.
     *
     * Example: `User::loadEagerly(User::all(), ['posts'])`, after which calling `$user->posts()` runs no query.
     * Usually called through the finders instead: `User::all(with: ['posts'])`.
     *
     * @param static[] $models Models of this class to load the relationships for.
     * @param list<string> $relationships Names of relationship methods.
     *
     * @return static[] The same models, so the call can wrap a finder.
     *
     * @throws ORMException
     */
    public static function loadEagerly(array $models, array $relationships): array
    {
        if(! $models) {
            return $models;
        }

        foreach($relationships as $relationship)
        {
            $relation = static::relationship($relationship);
            $related = $relation->relatedModel;
            $key = $relation->foreignKey;

            if($relation instanceof BelongsTo)
            {
                // Each model holds the key, ex. posts.user_id: load all those users by id in one query.
                $ids = array_map(fn(Model $model) => $model->{$key}, $models)
                        |> array_unique(...)
                        |> array_filter(...);

                $byId = [];
                if(! empty($ids)) {
                    foreach($related::findAny($ids) as $found) {
                        $byId[$found->id] = $found;
                    }
                }

                foreach($models as $model) {
                    $model->lookedUpRelations[$relationship] = $byId[$model->{$key}] ?? null;
                }

                continue;
            }

            // The related models hold the key, ex. posts.user_id: load posts for every user in one query.
            // The ids come from our own rows and are ints, so they can be pasted into the SQL.
            $ids = implode(', ', array_map(fn(Model $model) => $model->id, $models));

            $byParent = [];
            foreach($related::select(where: "{$key} IN ({$ids})") as $found) {
                $byParent[$found->{$key}][] = $found;
            }

            $isMany = static::isManyRelationship($relationship);
            foreach($models as $model) {
                $group = $byParent[$model->id] ?? [];

                // An empty array or null still counts as loaded, so the method won't query again.
                $model->lookedUpRelations[$relationship] = $isMany ? $group : ($group[0] ?? null);
            }
        }

        return $models;
    }

    /**
     * The `#[HasChildren]` or `#[BelongsTo]` attribute on a relationship method.
     *
     * Static, because eager loading reads it once for a whole class, without an instance.
     *
     * @throws ORMException When the method doesn't exist or has neither attribute.
     */
    private static function relationship(string $method): RelationshipAttribute
    {
        try {
            $reflection = new ReflectionMethod(static::class, $method);
        } catch(ReflectionException) {
            throw new ORMException(static::class . " has no relationship method $method().");
        }

        // IS_INSTANCEOF matches any subclass of RelationshipAttribute, not just that exact class.
        $attributes = $reflection->getAttributes(RelationshipAttribute::class, ReflectionAttribute::IS_INSTANCEOF);

        if(! $attributes) {
            throw new ORMException(static::class . "::$method() has no #[HasChildren] or #[BelongsTo] attribute.");
        }

        /** @var RelationshipAttribute $instance */
        $instance =  $attributes[0]->newInstance();

        return $instance;
    }

    /**
     * Whether a relationship method returns many models (return type `array`) or one.
     */
    private static function isManyRelationship(string $method): bool
    {
        $type = new ReflectionMethod(static::class, $method)->getReturnType();

        return $type instanceof ReflectionNamedType && $type->getName() === 'array';
    }
}
