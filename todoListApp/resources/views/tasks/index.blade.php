@extends('layouts.app')

@section('content')
 
<div class="container mx-auto p-4">
    <div class="flex justify-between">
        <h1 class="text-2xl mb-4">My To-Do List</h1>
       <a href="{{ route('tasks.create') }}" class="bg-green-500 text-white p-2 mb-4 inline-block">
            Add New Task
        </a>
    </div>
     
    <ul>
        @foreach($tasks as $task)
        <li class="flex justify-between mb-2">
            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="{{ $task->completed ? 'line-through text-gray-500' : '' }}">
                    {{ $task->title }}
                </button>
            </form>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-500">Delete</button>
            </form>
        </li>
        @endforeach
    </ul>
    {{-- <ul>
        @foreach($tasks as $task)
        <li class="flex justify-between mb-2">
            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="{{ $task->completed ? 'line-through text-gray-500' : '' }}">
                    {{ $task->title }}
                </button>
            </form>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-500">Delete</button>
            </form>
        </li>
        @endforeach
    </ul> --}}
    
</div>
@endsection
