<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Successful | Mohit Hospital</title>
<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f5f7fa;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.success-card {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}
.success-card h1 {
    color: #28a745;
    margin-bottom: 15px;
}
.success-card p {
    font-size: 16px;
    color: #555;
    margin-bottom: 30px;
}
.success-card a {
    text-decoration: none;
    background: #0f6dfd;
    color: white;
    padding: 12px 24px;
    border-radius: 6px;
    font-size: 16px;
}
.success-card a:hover {
    background: #0b50cb;
}
</style>
</head>
<body>

<div class="success-card">
    <h1>Payment Successful! 🎉</h1>
    <p>Your transaction was completed successfully. Thank you for your purchase.</p>
    <a href="index.html">Return to Home</a>
</div>

<script>
    // Clear the cart on successful payment
    localStorage.removeItem("cart");
</script>

</body>
</html>
