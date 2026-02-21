<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Products';

// Handle actions
$action = $_POST['action'] ?? '';
if ($action === 'delete' && isset($_POST['id'])) {
    db_query("DELETE FROM products WHERE id=?", [(int)$_POST['id']]);
    set_flash('msg','Product deleted.'); set_flash('msg_type','success');
    header('Location: products.php'); exit;
}
if ($action === 'add_edit') {
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $slug        = slugify($title);
    $cat_id      = (int)($_POST['category_id'] ?? 0);
    $desc        = trim($_POST['description'] ?? '');
    $price       = (float)$_POST['price'];
    $sale_price  = $_POST['sale_price'] !== '' ? (float)$_POST['sale_price'] : null;
    $stock       = (int)$_POST['stock'];
    $featured    = isset($_POST['featured']) ? 1 : 0;
    $status      = $_POST['status'] ?? 'active';

    // Handle image upload
    $cover_image = $_POST['existing_image'] ?? null;
    if (!empty($_FILES['cover_image']['name'])) {
        $ext  = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        $fname = 'products/' . uniqid() . '.' . $ext;
        $dest  = __DIR__ . '/../assets/img/' . $fname;
        if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
        move_uploaded_file($_FILES['cover_image']['tmp_name'], $dest);
        $cover_image = 'assets/img/' . $fname;
    }

    if ($id) {
        db_query("UPDATE products SET title=?,slug=?,category_id=?,description=?,price=?,sale_price=?,stock=?,featured=?,status=?,cover_image=COALESCE(?,cover_image) WHERE id=?",
            [$title,$slug,$cat_id,$desc,$price,$sale_price,$stock,$featured,$status,$cover_image,$id]);
    } else {
        db_query("INSERT INTO products (title,slug,category_id,description,price,sale_price,stock,featured,status,cover_image) VALUES (?,?,?,?,?,?,?,?,?,?)",
            [$title,$slug,$cat_id,$desc,$price,$sale_price,$stock,$featured,$status,$cover_image]);
    }
    set_flash('msg', ($id ? 'Product updated.' : 'Product added.')); set_flash('msg_type','success');
    header('Location: products.php'); exit;
}

$products   = db_fetch_all("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC");
$categories = db_fetch_all("SELECT * FROM categories ORDER BY name");
$edit_product = isset($_GET['edit']) ? db_fetch_one("SELECT * FROM products WHERE id=?", [(int)$_GET['edit']]) : null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Products – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">

    <?php $flash=get_flash('msg'); if($flash): ?><div class="alert alert-<?= h(get_flash('msg_type')?:'success') ?>" style="margin-bottom:1rem;"><?= h($flash) ?></div><?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="admin-card" style="margin-bottom:1.5rem;">
      <div class="admin-card-header">
        <h5><?= $edit_product ? 'Edit Product: '.h($edit_product['title']) : 'Add New Product' ?></h5>
        <?php if ($edit_product): ?><a href="products.php" class="admin-btn admin-btn-outline admin-btn-sm">Cancel</a><?php endif; ?>
      </div>
      <div class="admin-card-body">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="add_edit">
          <?php if ($edit_product): ?><input type="hidden" name="id" value="<?= $edit_product['id'] ?>"><?php endif; ?>
          <input type="hidden" name="existing_image" value="<?= h($edit_product['cover_image'] ?? '') ?>">
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">Title *</label><input type="text" name="title" class="admin-input" value="<?= h($edit_product['title'] ?? '') ?>" required></div>
            <div class="admin-form-group"><label class="admin-label">Category</label><select name="category_id" class="admin-select"><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($edit_product['category_id']??0)==$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="admin-form-group"><label class="admin-label">Price (₹) *</label><input type="number" name="price" class="admin-input" step="0.01" value="<?= h($edit_product['price']??'') ?>" required></div>
            <div class="admin-form-group"><label class="admin-label">Sale Price (₹)</label><input type="number" name="sale_price" class="admin-input" step="0.01" value="<?= h($edit_product['sale_price']??'') ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Stock</label><input type="number" name="stock" class="admin-input" value="<?= h($edit_product['stock']??0) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Status</label><select name="status" class="admin-select"><option value="active" <?= ($edit_product['status']??'active')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($edit_product['status']??'')==='inactive'?'selected':'' ?>>Inactive</option></select></div>
          </div>
          <div class="admin-form-group"><label class="admin-label">Description</label><textarea name="description" class="admin-textarea"><?= h($edit_product['description']??'') ?></textarea></div>
          <div class="admin-form-group" style="display:flex;align-items:center;gap:1.5rem;">
            <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.88rem;font-weight:500"><input type="checkbox" name="featured" <?= ($edit_product['featured']??0)?'checked':'' ?>> Featured Product</label>
            <div><label class="admin-label" style="margin-bottom:.3rem">Cover Image</label><input type="file" name="cover_image" class="admin-input" accept="image/*"></div>
            <?php if ($edit_product && $edit_product['cover_image']): ?><img src="<?= SITE_URL ?>/<?= h($edit_product['cover_image']) ?>" style="width:60px;height:60px;border-radius:8px;object-fit:cover;" alt=""><?php endif; ?>
          </div>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> <?= $edit_product ? 'Update Product' : 'Add Product' ?></button>
        </form>
      </div>
    </div>

    <!-- Products Table -->
    <div class="admin-card">
      <div class="admin-card-header"><h5>All Products (<?= count($products) ?>)</h5></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Sales</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
              <td><img src="<?= SITE_URL ?>/<?= h($p['cover_image']??'assets/img/placeholder.jpg') ?>" class="product-thumb-sm" alt=""></td>
              <td style="font-weight:500"><?= h($p['title']) ?><?= $p['featured']?' <span class="badge badge-info" style="font-size:.6rem">★</span>':'' ?></td>
              <td><?= h($p['cat_name']??'—') ?></td>
              <td>₹<?= number_format($p['price'],2) ?><?= $p['sale_price']?' <span style="font-size:.75rem;color:#27ae60">→ ₹'.number_format($p['sale_price'],2).'</span>':'' ?></td>
              <td><?= $p['stock'] ?></td>
              <td><span class="badge <?= $p['status']==='active'?'badge-success':'badge-muted' ?>"><?= ucfirst($p['status']) ?></span></td>
              <td><?= number_format($p['sales_count']) ?></td>
              <td>
                <a href="?edit=<?= $p['id'] ?>" class="admin-btn admin-btn-outline admin-btn-sm"><i class="fas fa-edit"></i></a>
                <form method="post" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" data-confirm="Delete this product?"><i class="fas fa-trash"></i></button></form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
<script src="../js/admin.js"></script></body></html>
