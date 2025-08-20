<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Desktop Parts Shop</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      padding: 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
    }

    .back-button {
      display: block;
      margin: 10px auto 30px;
      padding: 10px 20px;
      font-size: 16px;
      background-color: #333;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }

    .card {
      width: 280px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: scale(1.03);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.3s;
    }

    .card img:hover {
      transform: scale(1.05);
    }

    .discount {
      position: absolute;
      top: 10px;
      left: 10px;
      background-color: crimson;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      font-size: 12px;
    }

    .prices {
      margin: 10px 0;
    }

    .original-price {
      text-decoration: line-through;
      color: gray;
      font-size: 14px;
    }

    .discounted-price {
      color: green;
      font-weight: bold;
      font-size: 18px;
    }

    .product-name {
      font-weight: bold;
      margin: 10px 0;
    }

    .buy-btn {
      display: inline-block;
      margin-bottom: 10px;
      padding: 8px 12px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      font-size: 14px;
    }

    .buy-btn:hover {
      background-color: #218838;
    }

    .card-container {
      position: relative;
    }

  </style>
</head>
<body>

  <button class="back-button" onclick="history.back()">← Back</button>
  <h1>Top Selling Desktop Parts</h1>

  <div class="row">
    <!-- CPU -->
    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">570 $</p>
        <p class="discounted-price">520 $</p>
      </div>
      <a href="buy.php?product=Intel Core i9&price=520">
        <img src="https://m.media-amazon.com/images/I/61ZCD4bL89L.jpg" alt="Intel Core i9">
      </a>
      <p class="product-name">Intel® Core™ i9</p>
      <a class="buy-btn" href="buy.php?product=Intel Core i9&price=520">Buy Now</a>
    </div>

    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">450 $</p>
        <p class="discounted-price">400 $</p>
      </div>
      <a href="buy.php?product=Intel Core i7&price=400">
        <img src="https://www.goldonecomputer.com/image/cache/catalog/Products/CPU/Intel%20Core%20i7%E2%80%8B%E2%80%8B%E2%80%8B%2014700KF-500x500.jpg" alt="Intel Core i7">
      </a>
      <p class="product-name">Intel® Core™ i7</p>
      <a class="buy-btn" href="buy.php?product=Intel Core i7&price=400">Buy Now</a>
    </div>

    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">490 $</p>
        <p class="discounted-price">450 $</p>
      </div>
      <a href="buy.php?product=AMD Ryzen 9&price=450">
        <img src="https://store974.com/cdn/shop/products/NewProject-2022-04-06T120620.137-626088.jpg?v=1649282093" alt="AMD Ryzen 9">
      </a>
      <p class="product-name">AMD Ryzen 9</p>
      <a class="buy-btn" href="buy.php?product=AMD Ryzen 9&price=450">Buy Now</a>
    </div>

    <!-- GPU -->
    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">3000 $</p>
        <p class="discounted-price">2900 $</p>
      </div>
      <a href="buy.php?product=Nvidia RTX 4090&price=2900">
        <img src="https://hwbusters.com/wp-content/uploads/2022/11/Asus-Rog-Strix-RTX-40903.jpeg" alt="Nvidia RTX 4090">
      </a>
      <p class="product-name">Nvidia RTX 4090</p>
      <a class="buy-btn" href="buy.php?product=Nvidia RTX 4090&price=2900">Buy Now</a>
    </div>

    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">2800 $</p>
        <p class="discounted-price">2700 $</p>
      </div>
      <a href="buy.php?product=Nvidia RTX 4080&price=2700">
        <img src="https://asset.msi.com/resize/image/global/product/product_1668062791d5e83a0a428d9b516392bbf97b12a90e.png62405b38c58fe0f07fcef2367d8a9ba1/1024.png" alt="Nvidia RTX 4080">
      </a>
      <p class="product-name">Nvidia RTX 4080</p>
      <a class="buy-btn" href="buy.php?product=Nvidia RTX 4080&price=2700">Buy Now</a>
    </div>

    <!-- RAM -->
    <div class="card card-container">
      <div class="discount">Discount</div>
      <div class="prices">
        <p class="original-price">70 $</p>
        <p class="discounted-price">65 $</p>
      </div>
      <a href="buy.php?product=RAM 32GB&price=65">
        <img src="https://m.media-amazon.com/images/I/713M7H5BexL.jpg" alt="RAM 32GB">
      </a>
      <p class="product-name">RAM 32GB</p>
      <a class="buy-btn" href="buy.php?product=RAM 32GB&price=65">Buy Now</a>
    </div>

  </div>
</body>
</html>
