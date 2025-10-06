<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title> Checklist of tasks</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        h1 { text-align:center; color:#333; }
        .task-list { max-width:600px; margin:20px auto; padding:0; list-style:none; }
        .task-list li { background:#fff; padding:15px; margin-bottom:10px; border-left:5px solid #4CAF50; }
        .completed { border-left-color:#2196F3; text-decoration:line-through; color:#888; }
        #taskForm { display:none; margin-bottom:20px auto;text-align: center; }
        input, textarea { width:50%; padding:10px; margin-bottom:10px; }
        button { padding:10px 20px; background:#3d863f; color:white; border:none; cursor:pointer; }
        #del{border-radius:10px; position: relative; left:60%;}
    </style>
    <script>
        function toggleForm() {
            var form = document.getElementById('taskForm');
            form.style.display = (form.style.display === 'none') ? 'block' : 'none';
        }
    </script>
</head>
<body>

<h1>Checklist of tasks</h1>

<!-- زر لإظهار الفورم -->
<div style="text-align:center; margin-bottom:20px;">
    <button onclick="toggleForm()">Add New Task</button>
</div>

<!-- الفورم المخفي -->
<form id="taskForm" action="{{route('task_maneger.store')}}" method="POST">
    @csrf
    <input type="text" name="title" placeholder=" Title" required>
    <textarea name="description" placeholder="Description "></textarea>
    <input type="text" name="status" placeholder=" Status"><br>
    <button type="submit"> Save</button>
</form>

<!-- عرض المهام -->
<ul class="task-list">
    @foreach($task as $t)
        <li class="{{ $t->status ? 'completed' : '' }}">
            <strong>{{ $t->title }}</strong><br>
            {{ $t->description }}<br><br>
            {{$t->Status}}
            <form action="{{route('task_maneger.destroy',$t->id)}}" method="POST">
                @csrf
                @method('Delete')
            <button id="del" type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>

</body>
</html>