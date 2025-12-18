<?php
$jsonData = file_get_contents('tovar.json');
$products = json_decode($jsonData, true);
if (!$products) {
    echo "Ошибка чтения файла";
}


if (isset($_GET['delete'])) {
    $deleteIndex = $_GET['delete'];
    
    if (isset($products[$deleteIndex])) {
        $deletedProduct = $products[$deleteIndex];
        
        unset($products[$deleteIndex]);
        
        $products = array_values($products);
        file_put_contents('tovar.json', json_encode($products, JSON_UNESCAPED_UNICODE));
    }
}

$categories = [];
foreach ($products as $index => $product) {
    $categories[$product['category']][] = [
        'index' => $index,
        'data' => $product
    ];
}

foreach ($categories as $category => $items) {
    echo "<h2>$category</h2>";
    foreach ($items as $item) {
        $product = $item['data'];
        $index = $item['index'];
        
        echo "<div>";
        echo "<img src='{$product['imageUrl']}' width='100'><br>";
        
        echo "{$product['name']} {$product['price']}р.<br>";
        echo "Описание: {$product['description']}<br>";
        echo "На складе: {$product['stock']} шт.";
        
        if ($product['offer']) {
            echo " | {$product['offer']}";
        }
        
        echo "<br><a href='?delete=$index'>Удалить</a>";
        
        echo "</div>";
        echo "_________________________________________________";
    }
}

$jsonData = file_get_contents('tovar.json');
$products = json_decode($jsonData, true);

if (isset($_GET['add'])) {
    $name = $_GET['name'] ?? '';
    $description = $_GET['description'] ?? '';
    $new_category = $_GET['new_category'] ?? '';
    $category_select = $_GET['category'] ?? '';
    $price = $_GET['price'] ?? '';
    $stock = $_GET['stock'] ?? '';
    $imageUrl = $_GET['imageUrl'] ?? '';
    $offer = $_GET['offer'] ?? '';
    

    if ($name && $description && $price && $stock) {
        if (is_numeric($price) && is_numeric($stock)) {
            $category = $new_category ? $new_category : $category_select;
            
            $newProduct = [
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'price' => (int)$price,
                'imageUrl' => $imageUrl,
                'stock' => (int)$stock,
                'offer' => $offer
            ];
            
            $products[] = $newProduct;
            
            file_put_contents('tovar.json', json_encode($products, JSON_UNESCAPED_UNICODE));
            
            echo "Товар добавлен";
        } else {
            echo "Цена и количество должны быть числами";
        }
    } else {
        echo "Заполните обязательные поля";
    }
}
?>

<h2>Добавить товар</h2>

<form method="GET">
    <p>Название*: <input type="text" name="name" required></p>
    <p>Описание*: <br><textarea name="description" required></textarea></p>
    <p>Новая категория: <input type="text" name="new_category"></p>
    <p>Или выберите категорию:
    <select name="category">
        <option value="">Выберите</option>
        <?php
        $categories = [];
        foreach ($products as $p) {
            if (!in_array($p['category'], $categories)) {
                $categories[] = $p['category'];
            }
        }
        foreach ($categories as $cat) {
            echo "<option value=\"$cat\">$cat</option>";
        }
        ?>
    </select></p>
    
    <p>Цена*: <input type="number" name="price" min="0" required></p>
    <p>Количество*: <input type="number" name="stock" min="0" required></p>
    <p>Изображение: <input type="text" name="imageUrl"></p>    
    <p>Акция: <input type="text" name="offer"></p>
    <input type="submit" name="add" value="Добавить">
</form>