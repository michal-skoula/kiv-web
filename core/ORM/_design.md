- [x] Casts
  - [x] ~~defined via Attributes `#[Cast(StringCast::class)]` or inferred from the property's type.~~ handled via interface + hard-coded defaults instead 
    - [x] Create a default set of casts, which are mapped as `dataType => Cast` in some kind of storage class or similar
    - [x] Throws on data it doesn't know how to handle
    - [x] Built-in casts
      - [x] Boolean
      - [x] String
      - [x] Int
      - [x] Float
      - [x] Datetime
      - [x] Enum
      - [x] JSON / Array
- [x] Database retrieval
  - [ ] Any non-static property with `#[Property(column: string|null = null)]` gets auto-resolved with the named constructors. column is nullable, by default assumes the same col name as the property.
  - [ ] `Model::find()` for easy retrieval of one instance (used in routing as an example)
  - [ ] Also Lets you choose to retrieve only certain specified columns
- [ ] Table joins
  - [ ] Each join is its own model, extending a base `JoinModel` class that defines a join strategy and query
- [ ] (?) Relationships: probably not. Still yet to decide.


---

## Relationships

- defined with `#[Has]` or `#[BelongsTo]` attributes, they say which side holds the foreign key
- the property type says how many, either `?Model` (one) or `array` (many)
- uses a property `{ get => $this->related('name') }` hook; one model or a collection is inferred from the property type