<?php

namespace Core\ORM\Traits;

use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\ORM\Attributes\Belongs;
use Core\ORM\Attributes\RelationshipAttribute;
use Core\ORM\Model;
use ReflectionAttribute;
use ReflectionException;
use ReflectionNamedType;
use ReflectionProperty;

/**
 * Reads relationship properties marked with #[Has] or #[Belongs], for use in property hooks,
 * and eager-loads them for many models at once.
 */
trait ResolvesRelationships
{
    /**
     * Related models already looked up, keyed by property name, so each relationship is queried once.
     * Filled either by the first read of the property, or by {@see self::loadEagerly()}.
     *
     * @var array<string, Model|Model[]|null>
     */
    private array $lookedUpRelations = [];

    /**
     * Reads a relationship property. Meant for a property hook:
     * ```
     * #[Belongs(User::class, 'user_id')]
     * public ?User $user { get => $this->related('user'); }
     *
     * #[Has(Post::class, 'user_id')]
     * public array $posts { get => $this->related('posts'); }
     * ```
     *
     * The property's type says whether it holds one model (`?User`) or many (`array`).
     *
     * @param string $relationship Name of the relationship property.
     *
     * @return Model|Model[]|null One model or null, or an array of models that may be empty.
     *
     * @throws ORMException
     */
    protected function getRelated(string $relationship): mixed
    {
        // Already looked up, or filled by loadEagerly().
        if(array_key_exists($relationship, $this->lookedUpRelations)) {
            return $this->lookedUpRelations[$relationship];
        }

        static $debug_counter = 0;
        App::log()->debug("Lazy-load #{$debug_counter} for {$relationship}");
        $debug_counter++;


        $relation = static::relationship($relationship);
        $isMany = static::isManyRelationship($relationship);
        $related = $relation->relatedModel;
        $key = $relation->foreignKey;

        if($relation instanceof Belongs) {
            if($isMany) {
                throw new ORMException(static::class . "::\$$relationship belongs to one model, type it as ?$related.");
            }

            // This model holds the key, ex. posts.user_id -> users.id
            $result = $related::find($this->{$key});
        }
        else {
            // The related models hold the key, ex. users.id <- posts.user_id
            $models = $related::select(where: "{$key} = ?", limit: $isMany ? null : 1, bindings: [$this->id]);
            $result = $isMany ? $models : ($models[0] ?? null);
        }

        $this->lookedUpRelations[$relationship] = $result;
        return $result;
    }

    /**
     * Loads relationships eagerly.
     *
     * Example: `User::loadEagerly(User::all(), ['posts'])`, after which reading `$user->posts` runs no query.
     * Usually called through the finders instead: `User::all(with: ['posts'])`.
     *
     * @param static[] $models Models of this class to load the relationships for.
     * @param list<string> $relationships Names of relationship properties.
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

        foreach($relationships as $property)
        {
            $relation = static::relationship($property);
            $related = $relation->relatedModel;
            $key = $relation->foreignKey;

            if($relation instanceof Belongs)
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
                    $model->lookedUpRelations[$property] = $byId[$model->{$key}] ?? null;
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

            $isMany = static::isManyRelationship($property);
            foreach($models as $model) {
                $group = $byParent[$model->id] ?? [];

                // An empty array or null still counts as loaded, so the hook won't query again.
                $model->lookedUpRelations[$property] = $isMany ? $group : ($group[0] ?? null);
            }
        }

        return $models;
    }

    /**
     * The `#[Has]` or `#[Belongs]` attribute on a relationship property.
     *
     * Static, because eager loading reads it once for a whole class, without an instance.
     *
     * @throws ORMException When the property doesn't exist or has neither attribute.
     */
    private static function relationship(string $property): RelationshipAttribute
    {
        try {
            $reflection = new ReflectionProperty(static::class, $property);
        } catch(ReflectionException) {
            throw new ORMException(static::class . " has no relationship property \$$property.");
        }

        // IS_INSTANCEOF matches any subclass of RelationshipAttribute, not just that exact class.
        $attributes = $reflection->getAttributes(RelationshipAttribute::class, ReflectionAttribute::IS_INSTANCEOF);

        if(! $attributes) {
            throw new ORMException(static::class . "::\$$property has no #[Has] or #[Belongs] attribute.");
        }

        /** @var RelationshipAttribute $instance */
        $instance =  $attributes[0]->newInstance();

        return $instance;
    }

    /**
     * Whether a relationship property holds many models (typed as `array`) or one.
     */
    private static function isManyRelationship(string $property): bool
    {
        $type = new ReflectionProperty(static::class, $property)->getType();

        return $type instanceof ReflectionNamedType && $type->getName() === 'array';
    }
}
