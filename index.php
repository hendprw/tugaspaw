<?php
include 'db.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;
$countSql = "SELECT COUNT(*) AS total FROM students WHERE name LIKE ? OR nim LIKE ? OR major LIKE ?";
$stmt = mysqli_prepare($conn, $countSql);
$like = "%" . $search . "%";
mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
$total = (int) $row['total'];
$pages = ($total > 0) ? ceil($total / $limit) : 1;
$sql = "SELECT * FROM students WHERE name LIKE ? OR nim LIKE ? OR major LIKE ? ORDER BY created_at DESC LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sssii', $like, $like, $like, $start, $limit);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Students - CRUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center py-10">
  <div class="w-full max-w-4xl bg-white rounded-2xl shadow p-6">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4 text-center">Students</h2>
    <div class="flex items-center justify-between mb-4">
      <form method="GET" class="flex w-2/3">
        <input type="text" name="search" placeholder="Search by name, NIM, major..." value="<?php echo htmlspecialchars($search); ?>" class="w-full border rounded-l-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-r-lg hover:bg-blue-600">Search</button>
      </form>
      <a href="add.php" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">+ Add New Student</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">NIM</th>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Major</th>
            <th class="px-4 py-2 text-left">Photo</th>
            <th class="px-4 py-2 text-center">Action</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2"><?php echo $row['id']; ?></td>
              <td class="px-4 py-2"><?php echo htmlspecialchars($row['nim']); ?></td>
              <td class="px-4 py-2"><?php echo htmlspecialchars($row['name']); ?></td>
              <td class="px-4 py-2"><?php echo htmlspecialchars($row['major']); ?></td>
              <td class="px-4 py-2">
                <?php if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])) { ?>
                  <img src="uploads/<?php echo rawurlencode($row['photo']); ?>" class="w-16 h-16 object-cover rounded-md">
                <?php } else { echo '<span class="text-gray-400">-</span>'; } ?>
              </td>
              <td class="px-4 py-2 text-center space-x-2">
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="text-blue-500 hover:underline">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?');" class="text-red-500 hover:underline">Delete</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <div class="flex justify-center mt-4 space-x-2">
      <?php for ($i = 1; $i <= $pages; $i++) {
          $q = '?page=' . $i . '&search=' . urlencode($search);
          if ($i == $page) {
              echo "<span class='px-3 py-1 bg-blue-500 text-white rounded'>$i</span>";
          } else {
              echo "<a href='$q' class='px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300'>$i</a>";
          }
      } ?>
    </div>
  </div>
</body>
</html>
