# Scoped Memoization Sample

A sample implementation of the “Scoped Memoization” concept, where only the necessary data is resolved once and shared within an evaluation scope.

See: https://zenn.dev/kalibora/articles/7621eb6a2638d0?locale=en

## Shipping Rules

1. Frozen items cannot be shipped to remote islands.
2. Large items cannot be shipped to remote islands.
3. Orders totaling 5,000 yen or more qualify for free shipping.
4. Premium members qualify for free shipping.
5. Otherwise, the standard shipping fee applies.

## Usage

```
$ composer install
```

Run the following command with `order-id` and `customer-id` as arguments:
```
$ ./bin/run.php 1 1
```
