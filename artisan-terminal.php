<?php

$password = "tasktrack@2026";

$output = "";
$command = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($_POST['password'] !== $password) {
        $output = "❌ Invalid Password";
    } else {

        $command = trim($_POST['command']);

        if (!empty($command)) {

            $artisanCommand = "php artisan " . escapeshellcmd($command);

            $output = shell_exec($artisanCommand . " 2>&1");

            if (!$output) {
                $output = "⚠️ No response returned.";
            }

        } else {
            $output = "⚠️ Please enter a command.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TaskTrack Terminal</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#050816;
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    overflow-x:hidden;

    display:flex;
    align-items:center;
    justify-content:center;

    padding:30px;

    position:relative;
}

/* glowing background */

body::before{
    content:'';
    position:fixed;
    inset:0;

    background:

    radial-gradient(
    circle at top left,
    rgba(0,245,160,.15),
    transparent 35%
    ),

    radial-gradient(
    circle at bottom right,
    rgba(139,92,246,.18),
    transparent 40%
    );

    z-index:0;
}

.terminal-card{

    width:100%;
    max-width:1000px;

    background:rgba(12,18,38,.88);

    border:1px solid rgba(255,255,255,.08);

    border-radius:28px;

    backdrop-filter:blur(18px);

    overflow:hidden;

    box-shadow:
    0 20px 80px rgba(0,0,0,.5);

    position:relative;
    z-index:2;
}

/* top bar */

.terminal-header{

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:22px 30px;

    border-bottom:1px solid rgba(255,255,255,.06);

    background:rgba(255,255,255,.02);
}

.logo{
    display:flex;
    align-items:center;
    gap:14px;
}

.logo-icon{

    width:52px;
    height:52px;

    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:
    linear-gradient(135deg,#00F5A0,#00D9F5,#8B5CF6);

    color:#fff;

    font-size:24px;
    font-weight:700;

    box-shadow:
    0 0 30px rgba(0,245,160,.25);
}

.logo-text h2{
    color:#fff;
    font-size:24px;
    font-weight:700;
}

.logo-text p{
    color:#8c98b5;
    font-size:13px;
}

.badge{

    background:rgba(0,245,160,.12);

    color:#00F5A0;

    padding:10px 18px;

    border-radius:50px;

    font-size:13px;

    border:1px solid rgba(0,245,160,.2);
}

/* body */

.terminal-body{
    padding:35px;
}

.form-group{
    margin-bottom:22px;
}

label{
    display:block;
    color:#fff;
    margin-bottom:10px;
    font-size:14px;
}

.input{

    width:100%;

    height:60px;

    border:none;

    outline:none;

    border-radius:18px;

    background:rgba(255,255,255,.04);

    border:1px solid rgba(255,255,255,.06);

    padding:0 22px;

    color:#fff;

    font-size:15px;
}

.input:focus{
    border-color:#00F5A0;
    box-shadow:
    0 0 0 4px rgba(0,245,160,.08);
}

.run-btn{

    width:100%;

    height:60px;

    border:none;

    border-radius:18px;

    cursor:pointer;

    font-size:17px;
    font-weight:600;

    color:#fff;

    background:
    linear-gradient(
    90deg,
    #00F5A0,
    #00D9F5,
    #8B5CF6);

    transition:.3s ease;
}

.run-btn:hover{
    transform:translateY(-3px);

    box-shadow:
    0 18px 35px rgba(0,217,245,.25);
}

/* output */

.output-box{

    margin-top:30px;

    background:#030712;

    border-radius:22px;

    padding:25px;

    border:1px solid rgba(255,255,255,.06);

    min-height:320px;

    overflow:auto;
}

.output-header{
    display:flex;
    align-items:center;
    justify-content:space-between;

    margin-bottom:18px;
}

.output-header h3{
    color:#fff;
    font-size:18px;
}

.command-tag{

    background:rgba(99,102,241,.12);

    color:#8B5CF6;

    padding:8px 14px;

    border-radius:50px;

    font-size:12px;
}

pre{

    color:#00F5A0;

    font-size:14px;

    line-height:1.8;

    white-space:pre-wrap;

    word-break:break-word;
}

/* responsive */

@media(max-width:768px){

    .terminal-header{
        flex-direction:column;
        gap:18px;
        align-items:flex-start;
    }

    .terminal-body{
        padding:25px;
    }

    .logo-text h2{
        font-size:20px;
    }
}

</style>

</head>
<body>

<div class="terminal-card">

    <div class="terminal-header">

        <div class="logo">

            <div class="logo-icon">
                ⚡
            </div>

            <div class="logo-text">
                <h2>TaskTrack Terminal</h2>
                <p>Laravel Artisan Command Runner</p>
            </div>

        </div>

        <div class="badge">
            Secure Artisan Console
        </div>

    </div>

    <div class="terminal-body">

        <form method="POST">

            <div class="form-group">

                <label>Password</label>

                <input
                type="password"
                name="password"
                class="input"
                placeholder="Enter Secure Password">

            </div>

            <div class="form-group">

                <label>Artisan Command</label>

                <input
                type="text"
                name="command"
                class="input"
                placeholder="Example: optimize:clear"
                value="<?= htmlspecialchars($command) ?>">

            </div>

            <button type="submit" class="run-btn">
                Run Command
            </button>

        </form>

        <div class="output-box">

            <div class="output-header">

                <h3>Terminal Output</h3>

                <?php if($command): ?>

                    <div class="command-tag">
                        php artisan <?= htmlspecialchars($command) ?>
                    </div>

                <?php endif; ?>

            </div>

            <pre><?= htmlspecialchars($output) ?></pre>

        </div>

    </div>

</div>

</body>
</html>