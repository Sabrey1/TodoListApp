@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1>Create To Do</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div>
            <label>Title</label>
            <input type="text" name="title" placeholder="Enter task title">
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" placeholder="Enter task description" rows="3"></textarea>
        </div>

        <div>
            <label>Start Date</label>
            <input type="date" name="start_date">
        </div>

        <div>
            <label>Priority</label>
            <select name="priority">
                <option value="" disabled selected>Select priority</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>

        <div>
            <label>Due Date</label>
            <input type="date" name="due_date">
        </div>

        <div>
            <label>Budget ($)</label>
            <input type="number" name="Budget" placeholder="Enter budget">
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="" disabled selected>Select status</option>
                <option value="Working">Working</option>
                <option value="Done">Done</option>
                <option value="Stuck">Stuck</option>
            </select>
        </div>

        <button type="submit">Add Task</button>
    </form>
</div>
<style>
    body {
        background-color: #f3f4f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
        max-width: 600px;
        margin: 50px auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 30px 40px;
    }

    h1 {
        text-align: center;
        color: #2563eb;
        margin-bottom: 25px;
        font-size: 28px;
    }

    label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="date"],
    input[type="number"],
    select,
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 15px;
        margin-bottom: 16px;
        transition: all 0.2s ease-in-out;
        box-sizing: border-box;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
    }

    button {
        width: 100%;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 12px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.1s ease;
    }

    button:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        transform: scale(1.02);
    }
</style>
@endsection
