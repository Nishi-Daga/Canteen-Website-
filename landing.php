<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Our Canteen </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            padding: 0;
            text-align: center;
            color: #444;
        }
        header {
            background-color: #191b9bff; /* olive green */
            padding: 40px 20px;
            color: white;
        }
        header h1 {
            margin: 0;
            font-size: 3em;
        }
        header p {
            font-size: 1.2em;
            margin-top: 10px;
        }
        main {
            margin: 40px auto;
            max-width: 600px;
        }
        .btn {
            background-color: #25a5c8ff;
            color: white;
            padding: 15px 30px;
            text-decoration: 
            font-size: 1.2em;h
            border-radius: 5px;
            display: inline-block;
            margin-top: 30px;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #fcc708ff; /* darker olive */
        }
        footer {
    /* Existing properties (keep these) */
    background-image: url('https://builtechllc.com/wp-content/uploads/2023/07/Howard-sg.jpg');'); /* Your background image */
    padding: 20px;
    font-size: 0.9em;
    color: #0004ff; /* This color seems off, maybe you meant #ffffff or a dark color? */

    /* NEW PROPERTIES to make it fill the space */
    min-height: calc(100vh - 150px); /* This is the key! Adjust '150px' if your header height changes. */
    width: 100%; /* Ensure it spans the full width */
    box-sizing: border-box; /* Important for padding/width calculation */

    /* Background image properties for the footer */
    background-size: cover;       /* Make the image cover the entire footer */
    background-position: center;  /* Center the image */
    background-repeat: no-repeat; /* Don't repeat the image */

    /* To center your footer content if desired (like the "Explore our menu..." text) */
    display: flex; /* Enables flexbox for centering */
    flex-direction: column; /* Stacks items vertically */
    justify-content: center; /* Centers items vertically */
    align-items: center; /* Centers items horizontally */
    text-align: center; /* For any text inside that isn't a flex item */
}
            margin-top: 60px;
            padding: 20px;
            font-size: 10.5em;
            color: #0004ffff;
	    width: 100%;
        }
    </style>
</head>

<body>
    <header>
        <h1>Welcome to Our Canteen</h1>
        <p>Your favorite spot for freshly brewed coffee & delicious snacks</p>
    </header><h2>
  <p>explore our menu and place your order quickly and easily.</p></h2>
	       <a href="menu.php" class="btn">View Menu</a>
        
        <a href="admin_login.php" class="btn">Admin Login</a>
    </main>
    <footer>
                                                                                                                                                                                                                                               
        
    </footer>
</body>
</html>
`