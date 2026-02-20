<?php
session_start();
$products=[
  "product1"=>[
    "price"=> "620",
    "img"=> "images/p1.jpg",
    "desc"=> "the product 1"
  ],

  "product2"=>[
    "price"=> "6500",
    "img"=> "images/p2.jpg",
    "desc"=> "the product 2"
  ],

  "product3"=>[
    "price"=> "6200",
    "img"=> "images/p3.jpg",
    "desc"=> "the product 3"
  ],

  "product4"=>[
    "price"=> "1000",
    "img"=> "images/p4.jpg",
    "desc"=> "the product 4"
  ],

  "product5"=>[
    "price"=> "5000",
    "img"=> "images/p5.jpg",
    "desc"=> "the product 5"
  ],

  "product6"=>[
    "price"=> "782",
    "img"=> "images/p6.jpg",
    "desc"=> "the product 6"
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>products</title>
  <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
      crossorigin="anonymous"
    />
 <style>
button {
 --glow-color: rgb(217, 176, 255);
 --glow-spread-color: rgba(191, 123, 255, 0.781);
 --enhanced-glow-color: rgb(231, 206, 255);
 --btn-color: rgb(100, 61, 136);
 border: .25em solid var(--glow-color);
 padding: 1em 3em;
 color: var(--glow-color);
 font-size: 15px;
 font-weight: bold;
 background-color: var(--btn-color);
 border-radius: 1em;
 outline: none;
 box-shadow: 0 0 1em .25em var(--glow-color),
        0 0 4em 1em var(--glow-spread-color),
        inset 0 0 .75em .25em var(--glow-color);
 text-shadow: 0 0 .5em var(--glow-color);
 position: relative;
 transition: all 0.3s;
}

button::after {
 pointer-events: none;
 content: "";
 position: absolute;
 top: 120%;
 left: 0;
 height: 100%;
 width: 100%;
 background-color: var(--glow-spread-color);
 filter: blur(2em);
 opacity: .7;
 transform: perspective(1.5em) rotateX(35deg) scale(1, .6);
}

button:hover {
 color: var(--btn-color);
 background-color: var(--glow-color);
 box-shadow: 0 0 1em .25em var(--glow-color),
        0 0 4em 2em var(--glow-spread-color),
        inset 0 0 .75em .25em var(--glow-color);
}

button:active {
 box-shadow: 0 0 0.6em .25em var(--glow-color),
        0 0 2.5em 2em var(--glow-spread-color),
        inset 0 0 .5em .25em var(--glow-color);
}
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <?php foreach ($products as $productName => $value): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo $value['img']; ?>" class="card-img-top" alt="<?php echo $productName; ?>" style="height: 200px; object-fit: cover;">
                    
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $productName; ?></h5>
                        <p class="card-text text-muted"><?php echo $value['desc']; ?></p>
                        <h6 class="text-primary fw-bold"><?php echo $value['price']; ?> EGP</h6>
                        <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<div class="d-flex justify-content-center my-5">
    <a href="home.html">
        <button>logout</button>
    </a>
</div>
<script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
      crossorigin="anonymous"
    ></script>
</body>
</html>
