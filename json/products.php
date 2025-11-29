<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $dst = "uploads/". $image;

    move_uploaded_file($_FILES['image']['tmp_name'], $dst);

    $data = json_decode(file_get_contents('products.json'), true);

    $data[] = [
        'title' => $title,
        'description' => $description,
        'price' =>  $price,
        'image' => $image
    ];

    file_put_contents('products.json', json_encode($data , JSON_PRETTY_PRINT));



}



?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un produit</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

</head>
<body >
  <div class="mt-10 bg-white p-6 rounded shadow">
    <form method="POST" enctype="multipart/form-data">
        <label for="">Titer</label>
      <input class=" flex p-3 border block " type="text" name="title" placeholder="titre" required >
      <label for="" class="p-2 m-2">description</label>
      <input class=" flex p-3 border block"  name="description" placeholder="Description" required >
      <label for="">number</label>
      <input class=" flex p-3 border block "  type="number" name="price" required >
      <label for="">image</label>
      <input class=" flex p-3 border block "  type="file" name="image" required >
      <button  class="block bg-blue-400 w-40 mt-2 rounded" type="submit">Ajouter</button>
    </form>
  </div>

<?php
    $products = json_decode(file_get_contents('products.json'), true);
?>

<div>
    <h1 class="text-2xl font-bold mb-4">Liste de produits</h1>
    <div class="grid grid-cols-3 gap-4">
        <?php foreach($products as $pro): ?>
            <div class="border p-4 rounded shadow">
                <img src="uploads/<?php echo $pro['image']; ?>" 
                     alt="<?php echo $pro['title']; ?>" 
                     class="w-full h-40 object-cover mb-2">
                <h2 class="font-bold text-lg"><?php echo $pro['title']; ?></h2>
                <p><?php echo $pro['description']; ?></p>
                <p class="text-green-600 font-bold"><?php echo $pro['price']; ?> DH</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>