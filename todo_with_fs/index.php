<?php

$todos = [];
if(file_exists('todo.json')){
    $json = file_get_contents('todo.json');
    $todos = json_decode($json,true);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo list with fs</title>
    <style>
        /* General Reset and Body Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1a1a2e; /* Dark, deep space color */
            color: #e4e4e4; /* Light text for contrast */
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Main Container/Wrapper */
        .todo-container {
            width: 100%;
            max-width: 600px; /* Constrain width for better readability */
            background-color: #2e2e4e; /* Slightly lighter dark background */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); /* Deep shadow */
        }

        h1 {
            color: #94d2bd; /* Accent color for the title */
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Input Form Styling */
        .new-todo-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .new-todo-form input[type="text"] {
            flex-grow: 1;
            padding: 12px 15px;
            border: 2px solid #5a5a7e;
            border-radius: 8px;
            background-color: #1a1a2e;
            color: #e4e4e4;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .new-todo-form input[type="text"]:focus {
            border-color: #e9c46a; /* Gold/yellow focus ring */
            outline: none;
        }

        /* Button Styling (General) */
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.1s;
        }

        .add-button {
            background-color: #2a9d8f; /* Teal/cyan for Add */
            color: white;
        }
        
        .add-button:hover {
            background-color: #21867a;
            transform: translateY(-1px);
        }

        .delete-button {
            background-color: #e76f51; /* Coral/orange for Delete */
            color: white;
            padding: 8px 15px;
            font-size: 14px;
        }

        .delete-button:hover {
            background-color: #cf6247;
        }
        
        /* To-Do Item List Styling */
        .todo-item {
            display: flex;
            align-items: center;
            justify-content: space-between; /* Space out the name and delete button */
            padding: 15px;
            margin-bottom: 10px;
            background-color: #3e3e60; /* Item background */
            border-radius: 8px;
            transition: background-color 0.3s, opacity 0.3s;
        }

        .todo-item:hover {
            background-color: #4a4a70; /* Slight hover effect */
        }
        
        .todo-content-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-grow: 1;
        }

        /* Completed State Styling */
        .completed {
            opacity: 0.6; /* Dim completed items */
            background-color: #33334d;
        }

        .completed .todo-name {
            text-decoration: line-through;
            color: #94d2bd;
        }

        /* Custom Checkbox Styling (using hidden input and a label) */
        input[type="checkbox"] {
            /* Hide default checkbox */
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            width: 20px;
            height: 20px;
            background-color: #5a5a7e;
            border-radius: 5px;
            position: relative;
            transition: background-color 0.2s;
        }

        input[type="checkbox"]:checked {
            background-color: #2a9d8f;
        }

        input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 14px;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <div class="todo-container">
        <h1>🚀 My Awesome To-Do List</h1>
        
        <form class="new-todo-form" action="newtodo.php" method="post">
            <input type="text" name="todo_name" placeholder="Enter a new task..." required>
            <button class="add-button">Add Task</button>
        </form>
        
        <?php foreach ($todos as $todoName => $todo): ?>
            <div class="todo-item <?php echo $todo['completed'] ? 'completed' : '' ?>">
                
                <div class="todo-content-wrapper">
                    <form action="change_status.php" method="post">
                        <input type="hidden" name="todo_name" value="<?php echo htmlspecialchars($todoName) ?>">    
                        <input type="checkbox" <?php echo $todo['completed'] ? 'checked' : '' ?> >
                    </form>
                    
                    <span class="todo-name"><?php echo htmlspecialchars($todoName) ?></span>
                </div>

                <form action="delete.php" method="post">
                    <input type="hidden" name="todo_name" value="<?php echo htmlspecialchars($todoName) ?>">
                    <button class="delete-button">Delete</button>
                </form>
            </div>
        <?php endforeach; ?> 
    </div>
    <script>
        const checkboxes = document.querySelectorAll('input[type=checkbox]');
        checkboxes.forEach(ch => { 
            ch.onclick = function () {
                this.parentNode.submit();
            }
        })
    </script>
</body>
</html>