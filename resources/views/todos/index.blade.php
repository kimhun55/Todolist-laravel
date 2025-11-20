@extends('layouts.app')

@section('title', 'รายการ Todo')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">รายการ Todo ทั้งหมด</h2>
        <a href="{{ route('todos.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
            ➕ เพิ่ม Todo ใหม่
        </a>
    </div>

    @if($todos->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 text-lg">ยังไม่มี Todo ในระบบ</p>
            <p class="text-gray-400 mt-2">เริ่มต้นด้วยการเพิ่ม Todo ใหม่!</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($todos as $todo)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="text-2xl focus:outline-none hover:scale-110 transition-transform">
                                        @if($todo->completed)
                                            ✅
                                        @else
                                            ⬜
                                        @endif
                                    </button>
                                </form>
                                
                                <div class="flex-1">
                                    <div class="flex items-center gap-4">
                                        @if($todo->image)
                                            <img src="{{ asset('storage/' . $todo->image) }}" alt="{{ $todo->title }}" class="w-16 h-16 object-cover rounded">
                                        @endif
                                        <div class="flex-1">
                                            <h3 class="text-xl font-semibold {{ $todo->completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                                {{ $todo->title }}
                                            </h3>
                                            @if($todo->description)
                                                <p class="text-gray-600 mt-1 {{ $todo->completed ? 'line-through' : '' }}">
                                                    {{ $todo->description }}
                                                </p>
                                            @endif
                                            <p class="text-sm text-gray-400 mt-2">
                                                สร้างเมื่อ: {{ $todo->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2 ml-4">
                            <a href="{{ route('todos.show', $todo) }}" 
                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                👁️ ดู
                            </a>
                            <a href="{{ route('todos.edit', $todo) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                ✏️ แก้ไข
                            </a>
                            <form action="{{ route('todos.destroy', $todo) }}" 
                                  method="POST" 
                                  class="inline"
                                  onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบ Todo นี้?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    🗑️ ลบ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 bg-white rounded-lg shadow p-4">
            <div class="flex justify-between text-sm text-gray-600">
                <span>ทั้งหมด: {{ $todos->count() }} รายการ</span>
                <span>เสร็จแล้ว: {{ $todos->where('completed', true)->count() }} รายการ</span>
                <span>ยังไม่เสร็จ: {{ $todos->where('completed', false)->count() }} รายการ</span>
            </div>
        </div>
    @endif
</div>
@endsection
