<?php
include "config.php";
session_start();

$user = $_SESSION['user'] ?? null;
$isAdmin = $user && $user['role'] === 'admin';

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'add' && $isAdmin) {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $author_id = $user["id"];

    $stmt = $conn->prepare("INSERT INTO blogs (title, content, author_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $title, $content, $author_id);
    $stmt->execute();
    header("Location: blog.php");
    exit;
}

// Handle Edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'edit' && $isAdmin) {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $content = $_POST["content"];

    $stmt = $conn->prepare("UPDATE blogs SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    header("Location: blog.php");
    exit;
}

// Handle Delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'delete' && $isAdmin) {
    $id = $_POST["id"];
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: blog.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blogs - Simple Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    .post-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .post-card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.15); }
    .btn-primary { transition: background-color 0.3s ease, transform 0.2s ease; }
    .btn-primary:hover { background-color: #ff6f61; transform: scale(1.05); }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">
  <?php include "navbar.php"; ?>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-2xl md:text-3xl font-semibold">Latest Blog Posts</h2>
      <?php if ($isAdmin): ?>
        <button onclick="openModal('addPostModal')" class="btn-primary bg-blue-600 text-white font-medium py-2 px-4 rounded-lg">+ Add Blog</button>
      <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $result = $conn->query("SELECT blogs.*, users.username FROM blogs JOIN users ON blogs.author_id = users.id ORDER BY blogs.id DESC");
      while ($row = $result->fetch_assoc()):
      ?>
        <div class="post-card bg-white rounded-xl shadow-md p-6">
          <h3 class="text-xl font-semibold text-blue-600 mb-2"><?= htmlspecialchars($row['title']); ?></h3>
          <p class="text-gray-600 mb-4"><?= htmlspecialchars(substr($row['content'], 0, 120)); ?>...</p>
          <p class="text-sm text-gray-500 mb-4">By <?= htmlspecialchars($row['username']); ?></p>

          <?php if ($isAdmin): ?>
            <div class="flex space-x-3">
              <button 
                onclick="openEditModal(<?= $row['id']; ?>, '<?= htmlspecialchars(addslashes($row['title'])); ?>', '<?= htmlspecialchars(addslashes($row['content'])); ?>')" 
                class="text-blue-600 hover:underline">Edit</button>
              <button 
                onclick="openDeleteModal(<?= $row['id']; ?>)" 
                class="text-red-600 hover:underline">Delete</button>
            </div>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Add Modal -->
  <div id="addPostModal" class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="bg-white rounded-xl p-8 max-w-md w-full shadow-2xl">
      <h3 class="text-2xl font-bold mb-6">Add New Blog</h3>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="mb-4">
          <label class="block text-sm font-medium">Title</label>
          <input type="text" name="title" class="w-full border px-3 py-2 rounded-lg" required>
        </div>
        <div class="mb-6">
          <label class="block text-sm font-medium">Content</label>
          <textarea name="content" rows="5" class="w-full border px-3 py-2 rounded-lg" required></textarea>
        </div>
        <div class="flex justify-end space-x-4">
          <button type="button" onclick="closeModal('addPostModal')" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
          <button type="submit" class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg">Submit</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Modal -->
  <div id="editPostModal" class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="bg-white rounded-xl p-8 max-w-md w-full shadow-2xl">
      <h3 class="text-2xl font-bold mb-6">Edit Blog</h3>
      <form method="POST">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="editId">
        <div class="mb-4">
          <label class="block text-sm font-medium">Title</label>
          <input type="text" name="title" id="editTitle" class="w-full border px-3 py-2 rounded-lg" required>
        </div>
        <div class="mb-6">
          <label class="block text-sm font-medium">Content</label>
          <textarea name="content" id="editContent" rows="5" class="w-full border px-3 py-2 rounded-lg" required></textarea>
        </div>
        <div class="flex justify-end space-x-4">
          <button type="button" onclick="closeModal('editPostModal')" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
          <button type="submit" class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg">Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Modal -->
  <div id="deletePostModal" class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="bg-white rounded-xl p-8 max-w-md w-full shadow-2xl text-center">
      <h3 class="text-xl font-bold mb-4">Are you sure?</h3>
      <p class="mb-6">This blog post will be permanently deleted.</p>
      <form method="POST" class="flex justify-center space-x-4">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" id="deleteId">
        <button type="button" onclick="closeModal('deletePostModal')" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Delete</button>
      </form>
    </div>
  </div>

  <script>
    function openModal(id) {
      document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
      document.getElementById(id).classList.add('hidden');
    }
    function openEditModal(id, title, content) {
      document.getElementById('editId').value = id;
      document.getElementById('editTitle').value = title;
      document.getElementById('editContent').value = content;
      openModal('editPostModal');
    }
    function openDeleteModal(id) {
      document.getElementById('deleteId').value = id;
      openModal('deletePostModal');
    }
  </script>
</body>
</html>
