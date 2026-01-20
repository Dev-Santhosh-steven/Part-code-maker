<!DOCTYPE html>
<html>
<head>
    <title>Links</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
 <style>
    .menu-container {
        position: relative;
        display: inline-block;
    }

    .menu-btn {
        background: #2c3e50;
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    .menu-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: #f9f9f9;
        min-width: 200px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        border-radius: 5px;
        z-index: 1000;
    }

    .menu-content a {
        color: #333;
        padding: 10px 15px;
        text-decoration: none;
        display: block;
        transition: background 0.2s;
    }

    .menu-content a:hover {
        background: #2c3e50;
        color: white;
    }

    .menu-container:hover .menu-content {
        display: block;
    }
</style>

<div class="menu-container">
    <div class="menu-btn">Menu</div>
    <div class="menu-content">
        <a href="{{ route('models.create') }}">Create Model Name</a>
        <a href="{{ route('part_names.create') }}">Create Part Name</a>
        <a href="{{ route('capacity.create') }}">Create Capacity</a>
        <a href="{{ route('description.create') }}">Create Description</a>
        <a href="{{ route('categories.create') }}">Create Category</a>
        <a href="{{ route('brands.create') }}">Create Brand</a>
        <a href="{{ route('standard_part_names.create') }}">Create Standard Part Name</a>
        <a href="{{ route('suppliers.create') }}">Create Supplier</a>
        <a href="{{ route('varients.create') }}">Check Varients</a>
    </div>
</div>

</body>
</html>
