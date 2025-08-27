<?php
require "dashboard_selection_tables.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap5/css/bootstrap.css">
    <script src="./bootstrap5/js/bootstrap.js"></script>
    <link rel="stylesheet" href="table.css">
    <title>Document</title>

</head>

<body>
    <div class="row" id="row">
        <div class="col-12">
            <table class="table" id="table2">
                <thead>
                    <tr>
                        <th colspan="4" style="text-align: center;">Admins Table</th>
                    </tr>
                    <tr>
                        <th>ID || d,fnmnb</th>
                        <th>fullName || dfvdvdfvdfv</th>
                        <th>Email || fdvdfvdfvdfv</th>
                        <th>password || fdvdfvdf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        // output data of each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                            <td>" . $row["id"] . "</td>
                                            <td>" . $row["fullname"] . "</td>
                                            <td>" . $row["email"] . "</td>
                                            <td>" . $row["password"] . "</td>
                                        </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No results found</td></tr>";
                    }

                    ?>

                </tbody>
            </table>
            <button class="showFormBtn" data-form="form1">إظهار النموذج 1</button>
            <button class="showFormBtn" data-form="form2">إظهار النموذج 2</button>
            <button class="showFormBtn" data-form="form3">إظهار النموذج 3</button>

            <div id="overlay"></div>

            <div id="form1" class="popupForm">
                <button class="closeBtn">X</button>
                <h2>النموذج 1</h2>
                <form>
                    <label for="name1">الاسم:</label>
                    <input type="text" id="name1" name="name"><br><br>
                    <label for="email1">البريد الإلكتروني:</label>
                    <input type="email" id="email1" name="email"><br><br>
                    <input type="submit" value="إرسال">
                </form>
            </div>

            <div id="form2" class="popupForm">
                <button class="closeBtn">X</button>
                <h2>النموذج 2</h2>
                <form>
                    <label for="name2">الاسم:</label>
                    <input type="text" id="name2" name="name"><br><br>
                    <label for="email2">البريد الإلكتروني:</label>
                    <input type="email" id="email2" name="email"><br><br>
                    <input type="submit" value="إرسال">
                </form>
            </div>

            <div id="form3" class="popupForm">
                <button class="closeBtn">X</button>
                <h2>النموذج 3</h2>
                <form>
                    <label for="name3">الاسم:</label>
                    <input type="text" id="name3" name="name"><br><br>
                    <label for="email3">البريد الإلكتروني:</label>
                    <input type="email" id="email3" name="email"><br><br>
                    <input type="submit" value="إرسال">
                </form>
            </div>


        </div>
    </div>
    <script>
        // الحصول على العناصر
        var showFormBtns = document.querySelectorAll(".showFormBtn");
        var forms = document.querySelectorAll(".popupForm");
        var overlay = document.getElementById("overlay");
        var closeBtns = document.querySelectorAll(".closeBtn");

        // إظهار النموذج والخلفية المغبشة عند الضغط على الزر المناسب
        showFormBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                var formId = this.getAttribute("data-form");
                forms.forEach(function(form) {
                    form.style.display = "none"; // إخفاء جميع النماذج
                });
                document.getElementById(formId).style.display = "block"; // إظهار النموذج المطلوب
                overlay.style.display = "block"; // إظهار الخلفية المغبشة
            });
        });

        // إخفاء النموذج والخلفية المغبشة عند الضغط على زر الإغلاق
        closeBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                this.parentElement.style.display = "none";
                overlay.style.display = "none";
            });
        });

        // إخفاء النموذج عند الضغط خارج النموذج
        overlay.addEventListener("click", function() {
            forms.forEach(function(form) {
                form.style.display = "none"; // إخفاء جميع النماذج
            });
            overlay.style.display = "none"; // إخفاء الخلفية المغبشة
        });
    </script>
</body>

</html>