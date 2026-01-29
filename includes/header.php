<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Patient Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="py-3 site-header" role="banner">
    <div class="container d-flex align-items-center gap-3">
        <a class="brand" href="../patients/list.php">
            <span class="logo-circle"><i class="bi bi-hospital"></i></span>
            <span>Hospital Patient Management</span>
        </a>
        <div class="ms-auto d-flex gap-2 align-items-center">
            <form class="d-flex" action="../patients/list.php" method="get">
                <input name="search" class="form-control form-control-sm" placeholder="Search patients" aria-label="Search">
                <button class="btn btn-primary btn-sm ms-2"><i class="bi bi-search"></i></button>
            </form>
            <a href="../patients/create.php" class="btn btn-success btn-sm ms-3"><i class="bi bi-person-plus"></i> Add</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
