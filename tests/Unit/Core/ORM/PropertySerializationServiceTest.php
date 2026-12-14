<?php

namespace Tests\Unit\Core\ORM;

use Core\ORM\Services\PropertySerializationService as Service;
use ArrayIterator;
use Core\Exceptions\ORMMappingException;
use Countable;
use ReflectionIntersectionType;
use ReflectionNamedType;
use ReflectionProperty;
use ReflectionUnionType;
use stdClass;
use Traversable;
use Tests\Unit\Core\ORM\Fixtures\FormData;
use Tests\Unit\Core\ORM\Fixtures\Priority;
use Tests\Unit\Core\ORM\Fixtures\Status;
use UnitEnum;

covers(Service::class);

/**
 * Reads the declared type of a property on a throwaway class,
 * so each test case can name the type it wants by property name.
 */
function propertyType(string $property): ReflectionNamedType|ReflectionUnionType|ReflectionIntersectionType
{
    $holder = new class {
        public string $string;
        public int $int;
        public ?int $nullableInt;
        public bool $bool;
        public array $array;
        public Status $stringEnum;
        public Priority $intEnum;
        public FormData $formData;

        public stdClass $plainClass;
        public int|string $union;
        public Countable&Traversable $intersection;
    };

    return new ReflectionProperty($holder, $property)->getType();
}

// [property type, property value, column value]
dataset('conversions', [
    'string' => ['string', 'hello', 'hello'],
    'int' => ['int', 42, 42],
    '?int with a value' => ['nullableInt', 42, 42],
    '?int with null' => ['nullableInt', null, null],
    'bool true' => ['bool', true, 1],
    'bool false' => ['bool', false, 0],
    'associative array' => ['array', ['foo' => 'bar', 'baz' => 1], '{"foo":"bar","baz":1}'],
    'regular array' => ['array', [1, 2, 3], '[1,2,3]'],
    'string backed enum' => ['stringEnum', Status::DRAFT, 'draft'],
    'int backed enum' => ['intEnum', Priority::HIGH, 3],
    'FormData custom class' => [
        'formData',
        new FormData('Jan', 30, 'jan@example.com', null),
        '{"name":"Jan","age":30,"email":"jan@example.com","message":null}',
    ],
]);

it('serializes a property value into its column value', function (string $property, mixed $value, mixed $column) {
    expect(Service::serialize(propertyType($property), $value))
        ->toBe($column);
})->with('conversions');

it('deserializes a column value into its property value', function (string $property, mixed $value, mixed $column) {
    $result = Service::deserialize(propertyType($property), $column);

    // FormData is a new instance each time
    is_object($value) && ! $value instanceof UnitEnum
        ? expect($result)->toEqual($value)
        : expect($result)->toBe($value);
})->with('conversions');

// [property type, property value, column value, expected exception]
dataset('unsupported', [
    'class without the interface' => [
        'plainClass',
        new stdClass(),
        '{}',
        ORMMappingException::typeNotSupported(propertyType('plainClass'), 'It must implement ModelPropertySerializable.'),
    ],
    'union type' => [
        'union',
        42,
        42,
        ORMMappingException::unionTypeNotSupported()
    ],
    'intersection type' => [
        'intersection',
        new ArrayIterator(),
        '[]',
        ORMMappingException::intersectionTypeNotSupported()
    ],
    'null on a non-nullable type' => [
        'int',
        null,
        null,
        ORMMappingException::typeNotSupported(propertyType('int'), 'It does not allow null values.'),
    ],
]);

it('throws when serializing an unsupported property', function (string $property, mixed $value, mixed $column, ORMMappingException $expected) {
    expect(fn () => Service::serialize(propertyType($property), $value))
        ->toThrow($expected);
})->with('unsupported');

it('throws when deserializing an unsupported property', function (string $property, mixed $value, mixed $column, ORMMappingException $expected) {
    expect(fn () => Service::deserialize(propertyType($property), $column))
        ->toThrow($expected);
})->with('unsupported');
