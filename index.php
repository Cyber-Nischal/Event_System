<?php 
require 'includes/db.php'; 
require 'includes/functions.php'; 

// 1. SESSION START: Must be the absolute first thing
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// 2. DATA FETCHING (Logic)
$search_title = $_GET['search'] ?? '';
$search_cat   = $_GET['cat_id'] ?? '';

$sql = "SELECT events.*, categories.name as cat_name 
        FROM events 
        LEFT JOIN categories ON events.category_id = categories.id 
        WHERE events.title LIKE ?";

$params = ["%$search_title%"];

if ($search_cat != "") {
    $sql .= " AND events.category_id = ?";
    $params[] = $search_cat;
}

$sql .= " ORDER BY event_date ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// 3. START DISPLAY
include 'includes/header.php'; 
?>

<?php if (isset($_GET['msg'])): ?>
    <div style="padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; font-weight: bold; 
        <?= $_GET['msg'] == 'deleted' ? 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;' : 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;' ?>">
        <?php 
            if ($_GET['msg'] == 'added') echo "✅ Event created successfully!";
            if ($_GET['msg'] == 'updated') echo "ℹ️ Event updated successfully!";
            if ($_GET['msg'] == 'deleted') echo "🗑️ Event deleted successfully!";
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'unauthorized'): ?>
    <div style="padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #fff3cd; color: #856404; border: 1px solid #ffeeba; text-align: center;">
        ⚠️ Access Denied: You do not have permission to do that.
    </div>
<?php endif; ?>

<h2>Event Directory</h2>

<fieldset style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #fff;">
    <legend style="padding: 0 10px; font-weight: bold; color: #333;">Search & Filter</legend>
    <form method="GET" action="index.php">
        <input type="text" name="search" id="searchBox" 
               placeholder="Search by title..." 
               value="<?= e($search_title) ?>" 
               onkeyup="showSuggestions(this.value)" autocomplete="off"
               style="padding: 10px; width: 250px; border: 1px solid #ccc; border-radius: 4px;">
        
        <select name="cat_id" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $search_cat == $cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor:pointer;">Filter</button>
        <a href="index.php" style="margin-left: 10px; text-decoration: none; color: #666; font-size: 0.9em;">Reset</a>
        
        <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:white; width:250px; z-index: 100; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 0 0 4px 4px;"></div>
    </form>
</fieldset>

<br>

<table border="1" width="100%" cellpadding="12" style="border-collapse: collapse; border: 1px solid #ddd; background: #fff;">
    <thead style="background: #343a40; color: white;">
        <tr>
            <th align="left">Event Title</th>
            <th align="left">Category</th>
            <th align="left">Date</th>
            <th align="left">Location</th>
            <th align="center">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $row): ?>
                <tr>
                    <td><strong><?= e($row['title']) ?></strong></td>
                    <td><span style="background: #eee; padding: 2px 8px; border-radius: 12px; font-size: 0.85em;"><?= e($row['cat_name'] ?? 'Uncategorized') ?></span></td>
                    <td><?= e($row['event_date']) ?></td>
                    <td><?= e($row['location']) ?></td>
                    <td align="center">
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="edit_event.php?id=<?= $row['id'] ?>" style="color: #007bff; text-decoration: none; font-weight: bold;">Edit</a> | 
                            <a href="delete_event.php?id=<?= $row['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this event?')" 
                               style="color:#d9534f; text-decoration: none; font-weight: bold;">Delete</a>
                        <?php else: ?>
                            <a href="view_details.php?id=<?= $row['id'] ?>" 
                               style="background-color: #17a2b8; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                               View Details & Register
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center; padding: 30px; color: #666;">No events found matching your criteria.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
function showSuggestions(str) {
    const suggestionBox = document.getElementById("suggestions");
    if (str.length < 2) {
        suggestionBox.innerHTML = "";
        suggestionBox.style.display = "none";
        return;
    }
    
    fetch("search_ajax.php?q=" + encodeURIComponent(str))
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                suggestionBox.style.display = "block";
                let html = "";
                data.forEach(item => {
                    html += `<div style="padding:10px; cursor:pointer; border-bottom:1px solid #eee;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'" onclick="document.getElementById('searchBox').value='${item}'; document.getElementById('suggestions').style.display='none';">${item}</div>`;
                });
                suggestionBox.innerHTML = html;
            } else {
                suggestionBox.style.display = "none";
            }
        });
}
document.addEventListener('click', (e) => {
    if (e.target.id !== 'searchBox') {
        document.getElementById('suggestions').style.display = 'none';
    }
});
</script>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/search.js"></script>