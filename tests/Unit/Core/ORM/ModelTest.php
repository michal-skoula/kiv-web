<?php

namespace Tests\Unit\Core\ORM;

use Core\App\Application;
use Core\App\DataStores\PathsManager;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\ORM\Model;
use Tests\Unit\Core\ORM\Fixtures\Post;
use Tests\Unit\Core\ORM\Fixtures\Status;

covers(Model::class);

beforeAll(function () {
    Application::bootstrap(
        paths: new PathsManager(__DIR__ . '/../../../../'),
        customEnv: [
            'DB_PATH' => 'db/database_tests.sqlite'
        ]
    );
});

beforeEach(function () {
    App::db()->exec(<<<SQL
    DROP TABLE IF EXISTS test_posts;
    CREATE TABLE test_posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        text TEXT,
        status TEXT NOT NULL,
        is_pinned INTEGER NOT NULL DEFAULT 0,
        view_count INTEGER NOT NULL DEFAULT 0,
        tags TEXT NOT NULL DEFAULT '[]',
        created_at TEXT NOT NULL,
        published_at TEXT
    );
    SQL);
});

afterEach(function () {
    App::db()->exec('DROP TABLE IF EXISTS test_posts');
});

/**
 * Column values for a valid Post, as `Post::new()` expects.
 *
 * @param array<string,mixed> $overrides
 *
 * @return array<string,mixed>
 */
function postColumns(array $overrides = []): array
{
    return [
        'title' => 'Tram 22 diverted via Malostranská',
        'text' => null,
        'status' => 'draft',
        'is_pinned' => false,
        'view_count' => 0,
        'tags' => '["trams","diversions"]',
        'published_at' => '2026-12-01T10:00:00+00:00',
        'created_at' => '2026-12-01T09:00:00+00:00',
        ...$overrides,
    ];
}

describe('creating and saving a new model', function ()
{
    it('saves it and sets its id', function () {
        $post = Post::new(postColumns());
        $post->save();

        expect(isset($post->id))->toBeTrue();
    });

    it('fails when a non-nullable column is missing', function () {
        $post = Post::new(array_diff_key(postColumns(), ['title' => null]));

        $post->save();
    })->throws(ORMException::class);

    it('returns the saved model when selecting the latest row', function () {
        $post = Post::new(postColumns(['title' => 'Metro C closed between Florenc and Kačerov']));
        $post->save();

        $latest = Post::select(orderBy: 'id DESC', limit: 1)[0];

        expect($latest->id)->toBe($post->id)
            ->and($latest->title)->toBe('Metro C closed between Florenc and Kačerov');
    });
});

it('returns the row with the lowest id from first()', function () {
    $post = Post::new(postColumns());
    $post->save();
    Post::new(postColumns())->save();

    expect(Post::first()->id)->toBe($post->id);
});

it('returns the most recently saved row from last()', function () {
    $post = Post::new(postColumns());
    $post->save();

    expect(Post::latest()->id)->toBe($post->id);
});

it('saves changes to a retrieved model', function () {
    $created = Post::new(postColumns());
    $created->save();

    $post = Post::find($created->id);
    $post->title = 'Tram 22 back on its regular route';
    $post->status = Status::PUBLISHED;
    $post->view_count = 42;
    $post->save();

    $found = Post::find($created->id);

    expect($found->title)->toBe('Tram 22 back on its regular route')
        ->and($found->status)->toBe(Status::PUBLISHED)
        ->and($found->view_count)->toBe(42);
});

describe('deleting a model', function () {
    it('fails before the model is saved', function () {
        Post::new(postColumns())->delete();
    })->throws(ORMException::class);

    it('removes the row after the model is saved', function () {
        $post = Post::new(postColumns());
        $post->save();
        $id = $post->id;

        $post->delete();

        expect(Post::find($id))->toBeNull();
    });
});

