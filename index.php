<!DOCTYPE html>
<html>
<head>
    <title>PHP Challenge</title>
    <style>
        body { font-family: monospace; max-width: 800px; margin: 50px auto; background: #1a1a1a; color: #0f0; }
        .challenge { background: #000; padding: 20px; margin: 20px 0; border: 1px solid #0f0; }
        pre { background: #111; padding: 10px; overflow-x: auto; }
        input { background: #000; color: #0f0; border: 1px solid #0f0; padding: 5px; margin: 5px; }
        button { background: #0f0; color: #000; border: none; padding: 5px 15px; cursor: pointer; }
        .success { color: #0f0; }
        .error { color: #f00; }
    </style>
</head>
<body>

<?php
$flag1 = "CRHC{w34k_typ3_c0mp4r1s0n}";
$flag2 = "CRHC{md5_h4sh_c0ll1s10n}";
$flag3 = "CRHC{4rr4y_md5_tr1ck}";
$flag4 = "CRHC{m4st3r_0f_w34k_typ3}";

// Challenge 1
echo "<div class='challenge'>";
echo "<h2>Challenge 1</h2>";
echo "<pre>";
echo htmlspecialchars('<?php
if ($_POST[\'code\'] == 1000) {
    echo $flag1;
}
?>');
echo "</pre>";

if (isset($_POST['code1'])) {
    if ($_POST['code1'] == 1000) {
        echo "<p class='success'>$flag1</p>";
    } else {
        echo "<p class='error'>Failed</p>";
    }
}
echo "<form method='post'>";
echo "<input name='code1' placeholder='code'>";
echo "<button>Submit</button>";
echo "</form>";
echo "</div>";

// Challenge 2
echo "<div class='challenge'>";
echo "<h2>Challenge 2</h2>";
echo "<pre>";
echo htmlspecialchars('<?php
$code = mt_rand();
if ($_POST[\'code\'] == md5($code)) {
    echo $flag2;
}
?>');
echo "</pre>";

if (isset($_POST['code2'])) {
    $code = mt_rand();
    if ($_POST['code2'] == md5($code)) {
        echo "<p class='success'>$flag2</p>";
    } else {
        echo "<p class='error'>Failed</p>";
    }
}
echo "<form method='post'>";
echo "<input name='code2' placeholder='code'>";
echo "<button>Submit</button>";
echo "</form>";
echo "</div>";

// Challenge 3
echo "<div class='challenge'>";
echo "<h2>Challenge 3</h2>";
echo "<pre>";
echo htmlspecialchars('<?php
if (md5($_POST[\'A\']) == md5($_POST[\'B\'])) {
    if ($_POST[\'A\'] != $_POST[\'B\']) {
        echo $flag3;
    }
}
?>');
echo "</pre>";

if (isset($_POST['A3']) && isset($_POST['B3'])) {
    if (md5($_POST['A3']) == md5($_POST['B3'])) {
        if ($_POST['A3'] != $_POST['B3']) {
            echo "<p class='success'>$flag3</p>";
        } else {
            echo "<p class='error'>A == B</p>";
        }
    } else {
        echo "<p class='error'>Failed</p>";
    }
}
echo "<form method='post'>";
echo "<input name='A3' placeholder='A'>";
echo "<input name='B3' placeholder='B'>";
echo "<button>Submit</button>";
echo "</form>";
echo "</div>";

// Challenge 4
echo "<div class='challenge'>";
echo "<h2>Challenge 4</h2>";
echo "<pre>";
echo htmlspecialchars('<?php
if (isset($_POST[\'A\']) && isset($_POST[\'B\'])) {
    if ($_POST[\'A\'] != $_POST[\'B\']) {
        if (strcmp($_POST[\'A\'], $_POST[\'B\']) == 0) {
            if (md5($_POST[\'A\']) == md5($_POST[\'B\'])) {
                echo $flag4;
            }
        }
    }
}
?>');
echo "</pre>";

if (isset($_POST['A4']) && isset($_POST['B4'])) {
    if ($_POST['A4'] != $_POST['B4']) {
        if (strcmp($_POST['A4'], $_POST['B4']) == 0) {
            if (md5($_POST['A4']) == md5($_POST['B4'])) {
                echo "<p class='success'>$flag4</p>";
            } else {
                echo "<p class='error'>MD5(A) != MD5(B)</p>";
            }
        } else {
            echo "<p class='error'>strcmp(A, B) != 0</p>";
        }
    } else {
        echo "<p class='error'>A == B</p>";
    }
}
echo "<form method='post'>";
echo "<input name='A4' placeholder='A'>";
echo "<input name='B4' placeholder='B'>";
echo "<button>Submit</button>";
echo "</form>";
echo "</div>";
?>

</body>
</html>