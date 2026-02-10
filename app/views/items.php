<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MVC Web Platform</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h1>Items Management</h1>
    <div class="form-group">
      <input id="name" placeholder="Item name">
    </div>
    <div class="form-group">
      <input id="price" type="number" placeholder="Price">
    </div>
    <button id="save">Save Item</button>
    <div class="status" id="status"></div>
    <ul id="list"></ul>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
