<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment | Mohit Hospital</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", sans-serif;
}

body{
    background:#f5f7fa;
}

/* NAVBAR */
header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:5px 60px;
    background:white;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    position:sticky;
    top:0;
    z-index:100;
}
.logo img{
    height:70px;
    width:70px;
    border-radius:50%;
}
nav{
    display:flex;
    flex-wrap:wrap;
}
nav a{
    text-decoration:none;
    margin:0 18px;
    color:#333;
    font-weight:500;
    font-size:15px;
}
nav a:hover,
nav a.active{
    color:#0f6dfd;
    border-bottom:2px solid #0f6dfd;
}
.search-box input{
    padding:7px 12px;
    border:1px solid #ccc;
    border-radius:20px;
    width:150px;
}

/* FORM BACKGROUND */
.page{
    min-height:100vh;
    background:
    linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url("https://images.unsplash.com/photo-1586773860418-d37222d8fce3");
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* FORM */
.wrapper{
    width:90%;
    max-width:900px;
    background:rgba(255,255,255,0.95);
    border-radius:15px;
    padding:40px;
    animation:fadeIn 1.2s ease;
}

h1{
    text-align:center;
    color:#2c3e50;
    margin-bottom:20px;
}

.msg{
    text-align:center;
    color:green;
    margin-bottom:15px;
    font-weight:bold;
}

form{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

input, select{
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
}

input:focus, select:focus{
    border-color:#3498db;
    outline:none;
    box-shadow:0 0 8px rgba(52,152,219,0.4);
}

.full{
    grid-column:1 / -1;
}

button{
    padding:15px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:768px){
    header{flex-direction:column; gap:8px;}
    nav{justify-content:center;}
    form{grid-template-columns:1fr;}
    .wrapper{padding:25px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header>
    <div class="logo">
        <img src="./logo.jpg" alt="Mohit Hospital Logo">
    </div>

    <nav>
        <a href="./index.html">Home</a>
        <a href="./services.html">Services</a>
        <a href="./about.html">About Us</a>
        <a href="./doctor.html">Our Doctor</a>
        <a href="./registration.php" class="active">Appointment</a>
        <a href="./contact.html">Contact</a>
        <a href="./pharmacy.html">Pharmacy</a>
        <a href="./cart.html">Cart</a>
    </nav>

    <div class="search-box">
        <input type="text" placeholder="Search…">
    </div>
</header>

<div class="page">
<div class="wrapper">
<h1>Hospital Appointment Registration</h1>

<?php
$conn = mysqli_connect("localhost","root","","hospital_db");
$message = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=$_POST['patient_name'];
    $age=$_POST['age'];
    $gender=$_POST['gender'];
    $phone=$_POST['phone'];
    $doctor=$_POST['doctor'];
    $date=$_POST['appointment_date'];

    $sql="INSERT INTO appointments
          (patient_name, age, gender, phone, doctor, appointment_date)
          VALUES
          ('$name','$age','$gender','$phone','$doctor','$date')";

    if(mysqli_query($conn,$sql)){
        $message="Appointment Registered Successfully!";
        echo "<script>
            window.onload=function(){
                generatePDF('$name','$age','$gender','$phone','$doctor','$date');
            }
        </script>";
    }else{
        $message="Error occurred while registering.";
    }
}

if($message!=""){
    echo "<div class='msg'>$message</div>";
}
?>

<form method="post">
    <input type="text" name="patient_name" placeholder="Patient Name" required>
    <input type="number" name="age" placeholder="Age" required>

    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>

    <input type="text" name="phone" placeholder="Phone Number" required>

    <select name="doctor" required>
        <option value="">Select Doctor</option>
        <option>Dr. Arjun Mehta - General Physician</option>
        <option>Dr. Neha Kapoor - Pediatrician</option>
        <option>Dr. Rahul Verma - Orthopedic Surgeon</option>
        <option>Dr. Ananya Sharma - Cardiologist</option>
        <option>Dr. Kavita Menon - Dermatologist</option>
        <option>Dr. Vivek Saini - Neurologist</option>
        <option>Dr. Ayesha Khan - Gynecologist</option>
        <option>Dr. Varun Desai - ENT Specialist</option>
        <option>Dr. Priya Natarajan - Ophthalmologist</option>
        <option>Dr. Sameer Patil - Urologist</option>
        <option>Dr. Rohit Malhotra - Nephrologist</option>
        <option>Dr. Meera Subramaniam - Oncologist</option>
        <option>Dr. Faizan Ali - Radiologist</option>
        <option>Dr. Sneha Reddy - Psychiatrist</option>
        <option>Dr. Harshvardhan Ray - Pulmonologist</option>
        <option>Dr. Ritu Garg - Endocrinologist</option>
    </select>

    <input type="date" name="appointment_date" required>

    <button class="full" type="submit">Register Appointment</button>
</form>

</div>
</div>

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
const { jsPDF } = window.jspdf;
function generatePDF(name, age, gender, phone, doctor, date){
    const doc=new jsPDF();
    doc.setFontSize(18);
    doc.text("Hospital Appointment Registration",20,20);
    doc.setFontSize(12);
    doc.text("Patient Name: "+name,20,40);
    doc.text("Age: "+age,20,50);
    doc.text("Gender: "+gender,20,60);
    doc.text("Phone: "+phone,20,70);
    doc.text("Doctor: "+doctor,20,80);
    doc.text("Appointment Date: "+date,20,90);
    doc.text("Status: Appointment Registered Successfully",20,110);
    doc.save("Appointment_Registration.pdf");
}
</script>

</body>
</html>