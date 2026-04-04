# Scoped Memoization Sample

## 送料の仕様

1.	冷凍商品かつ離島なら配送不可
2.	大型商品かつ離島なら配送不可
3.	合計5,000円以上なら送料無料
4.	プレミアム会員なら送料無料
5.	それ以外は通常送料

## Usage

```
$ composer install
```

下記のコマンドで実行、引数は order-id, customer-id
```
$ ./bin/run.php 1 1
```
