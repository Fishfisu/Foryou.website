<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Accessory Page</title>
  <style>
    html, body {
      font-family: sans-serif;
      display: flex;
      flex-wrap: wrap;
      margin: 0;
      padding: 0;
      justify-content: center;
      position: relative;
      min-height: 100vh;
      background: #f2f2f2;
    }

    /* Back Button */
    .back-button {
      position: fixed;
      top: 15px;
      left: 15px;
      background-color: #333;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-weight: normal;
      font-size: 14px;
      z-index: 1000;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      transition: background-color 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }
    .back-button:hover {
      background-color: #555;
    }

    /* Sections */
    .section {
      flex-wrap: wrap;
      position: relative;
      width: 100%;
      display: flex;
      gap: 10%;
      margin-top: 80px; /* leave space for back button */
      padding-bottom: 40px;
      justify-content: center;
    }

    .section-title {
      width: 100%;
      font-size: 2rem;
      font-weight: bold;
      text-align: center;
      margin-top: 40px;
    }

    /* Product Cards */
    .card {
      width: 300px;
      height: 350px;
      position: relative;
      box-shadow: rgba(0,0,0,0.16) 0px 10px 36px 0px,
                  rgba(0,0,0,0.06) 0px 0px 0px 1px;
      border-radius: 10px;
      background: white;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      padding: 10px;
      box-sizing: border-box;
    }

    .card img {
      width: 90%;
      height: auto;
      max-height: 180px;
      object-fit: contain;
      cursor: pointer;
      border-radius: 10px;
      transition: transform 0.3s ease;
    }
    .card img:hover {
      transform: scale(1.05);
    }

    button.discount {
      color: white;
      height: 25px;
      font-weight: bolder;
      background-color: red;
      border: none;
      border-radius: 4px;
      padding: 0 10px;
      cursor: default;
      align-self: flex-start;
    }

    .original-price {
      text-decoration: line-through;
      color: #999;
      font-weight: bold;
      font-size: 0.9rem;
    }

    .sale-price {
      color: white;
      background-color: red;
      border: 1px solid yellow;
      font-weight: bolder;
      font-size: 0.9rem;
      padding: 2px 8px;
      border-radius: 10px;
      margin-left: 10px;
    }

    .price-container {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
    }

    .product-name {
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
      text-align: center;
      margin-top: 5px;
    }

    @media screen and (max-width: 660px) {
      .section {
        flex-direction: column;
        align-items: center;
        gap: 30px;
        margin-top: 100px;
      }

      .card {
        width: 80%;
        height: auto;
        padding: 20px;
      }

      .card img {
        width: 100%;
        max-height: 250px;
        margin-bottom: 10px;
      }

      button.discount,
      .original-price,
      .sale-price,
      .product-name {
        align-self: center;
        margin: 0;
      }

      .price-container {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <!-- Back Button -->
  <a href="javascript:history.back()" class="back-button">← Back</a>

  <!-- Mouse Section -->
  <p class="section-title">Top Selling Mouse</p>
  <div class="section">
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">28 $</p>
        <span class="sale-price">22 $</span>
      </div>
      <a href="buy.php?product=Attack%20Shark%20X11&price=22">
        <img src="https://m.media-amazon.com/images/I/61Pn2Gw22LL.jpg" alt="Attack Shark X11">
      </a>
      <p class="product-name">Attack Shark X11</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">40 $</p>
        <span class="sale-price">35 $</span>
      </div>
      <a href="buy.php?product=Attack%20Shark%20X3&price=35">
        <img src="https://m.media-amazon.com/images/I/513wMuwZsQL.jpg" alt="Attack Shark X3">
      </a>
      <p class="product-name">Attack Shark X3</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">60 $</p>
        <span class="sale-price">52 $</span>
      </div>
      <a href="buy.php?product=Attack%20Shark%20R3&price=52">
        <img src="https://attackshark.com/cdn/shop/files/6_64e3fbed-0685-4cff-8650-13bf45b17a80.jpg?v=1737168023&width=1600" alt="Attack Shark R3">
      </a>
      <p class="product-name">Attack Shark R3</p>
    </div>
  </div>

  <!-- Keyboard Section -->
  <p class="section-title">Top Selling Keyboards</p>
  <div class="section">
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">55 $</p>
        <span class="sale-price">45 $</span>
      </div>
      <a href="buy.php?product=Aula%20F75&price=45">
        <img src="https://m.media-amazon.com/images/I/61T79euEq2L.jpg" alt="Aula F75">
      </a>
      <p class="product-name">Aula F75</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">70 $</p>
        <span class="sale-price">65 $</span>
      </div>
      <a href="buy.php?product=Leobog%20Hi75&price=65">
        <img src="https://sm.ign.com/t/ign_me/screenshot/default/thm_vawx.1200.jpg" alt="Leobog Hi75">
      </a>
      <p class="product-name">Leobog Hi75</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">48 $</p>
        <span class="sale-price">40 $</span>
      </div>
      <a href="buy.php?product=Mad%2060%20HE&price=40">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQonQN1wai0-Q83VVCPh7EcVkMOJk4TNOM92Q&s" alt="Mad 60 HE">
      </a>
      <p class="product-name">Mad 60 HE</p>
    </div>
  </div>

  <!-- Headphone Section -->
  <p class="section-title">Top Selling Headphones</p>
  <div class="section">
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">120 $</p>
        <span class="sale-price">100 $</span>
      </div>
      <a href="buy.php?product=Razer%20shark%20v2&price=100">
        <img src="https://m.media-amazon.com/images/I/51vUMenoNkL._UF1000,1000_QL80_.jpg" alt="Razer shark v2">
      </a>
      <p class="product-name">Razer shark v2</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">50 $</p>
        <span class="sale-price">45 $</span>
      </div>
      <a href="buy.php?product=Monka%20edition&price=45">
        <img src="https://www.marvo-tech.com/cdn/shop/files/1_a0a19229-ff3c-41ec-8069-650d4f4b9907_800x.jpg?v=1700534715" alt="Monka edition">
      </a>
      <p class="product-name">Monka edition</p>
    </div>
    <div class="card">
      <button class="discount">Discount</button>
      <div class="price-container">
        <p class="original-price">100 $</p>
        <span class="sale-price">90 $</span>
      </div>
      <a href="buy.php?product=Apple%20Airpods&price=90">
        <img src="https://khmersamnang.com/wp-content/uploads/2021/12/airpods-max-spacegray.jpg" alt="Apple Airpods">
      </a>
      <p class="product-name">Apple Airpods</p>
    </div>
  </div>

</body>
</html>
