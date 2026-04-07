<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
</head>

<body>
    <div class="container">
        <div class="asider">
            <ul>
                <?php
                $rows = $conn->prepare("SELECT category FROM category");
                $rows->execute();
                if ($rows->rowCount() > 0) {
                    while ($fetch_category = $rows->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <li><a
                                href="#<?= htmlspecialchars($fetch_category['category']); ?>"><?= htmlspecialchars($fetch_category['category']); ?></a>
                        </li>
                        <?php
                    }
                } ?>
            </ul>
        </div>

        <div class="content">
            <div class="search-container">
                <input type="text" class="search-input" placeholder="ابحث هنا..." id="search-input"
                    onkeyup="searchItems()">
            </div>

            <?php
            $rows = $conn->prepare("SELECT category FROM category");
            $rows->execute();
            if ($rows->rowCount() > 0) {
                while ($fetch_category = $rows->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div id="<?= htmlspecialchars($fetch_category['category']); ?>" class="section">
                        <h2><?= htmlspecialchars($fetch_category['category']); ?></h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Full Name</th>
                                    <th>Arabic Name</th>
                                    <th>Description</th>

                                </tr>
                            </thead>
                            <tbody class="item-list">
                                <?php
                                $items = $conn->prepare("SELECT name_code, name_full, name_arabic, description FROM items i
                                                          LEFT JOIN category c ON c.id_category = i.id_category
                                                          WHERE c.category = :category");
                                $items->bindValue(':category', $fetch_category['category']);
                                $items->execute();
                                if ($items->rowCount() > 0) {
                                    while ($fetch_items = $items->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                        <tr>
                                            <td style="border-left: 2px solid;"><?= htmlspecialchars($fetch_items['name_code']); ?></td>
                                            <td style="border-left: 2px solid;"><?= htmlspecialchars($fetch_items['name_full']); ?></td>
                                            <td style="border-left: 2px solid;"><?= htmlspecialchars($fetch_items['name_arabic']); ?></td>
                                            <td style="border-left: 2px solid;"><?= htmlspecialchars($fetch_items['description']); ?></td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="3">لا توجد عناصر</td></tr>'; // No items found message
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                }
            } ?>
        </div>
    </div>

    <script src="javascript/script.js"></script>
    <script>
        function searchItems() {
            var input, filter, sections, table, tr, td, i, j, txtValue;
            input = document.getElementById("search-input");
            filter = input.value.toLowerCase();
            sections = document.querySelectorAll(".section");

            sections.forEach(section => {
                table = section.querySelector("table");
                tr = table.getElementsByTagName("tr");

                let hasVisibleRows = false;

                for (i = 1; i < tr.length; i++) { // Start from 1 to skip header
                    tr[i].style.display = "none"; // Hide all rows
                    for (j = 0; j < tr[i].cells.length; j++) {
                        td = tr[i].cells[j];
                        if (td) {
                            txtValue = td.textContent || td.innerText;
                            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                                tr[i].style.display = ""; // Show the row
                                hasVisibleRows = true; // Mark that there are visible rows
                                break; // No need to check other cells
                            }
                        }
                    }
                }

                // Optionally hide the section if no rows are visible
                section.style.display = hasVisibleRows ? "" : "none";
            });
        }
    </script>
</body>

</html>