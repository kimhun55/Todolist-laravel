@extends('layouts.app')

@section('title', 'รายละเอียด Todo')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex justify-between items-start mb-6">
            <h2 class="text-2xl font-bold text-gray-800">รายละเอียด Todo</h2>
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $todo->completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ $todo->completed ? '✅ เสร็จแล้ว' : '⏳ รอดำเนินการ' }}
            </span>
        </div>

        @if($todo->image)
            <div class="mb-6">
                <h3 class="text-gray-600 font-semibold mb-2">รูปภาพ:</h3>
                <img src="{{ asset('storage/' . $todo->image) }}" alt="{{ $todo->title }}" class="w-full h-auto object-cover rounded-lg shadow-md">
            </div>
        @endif

        <div class="mb-6">
            <h3 class="text-gray-600 font-semibold mb-2">หัวข้อ:</h3>
            <p class="text-xl text-gray-800 {{ $todo->completed ? 'line-through' : '' }}">
                {{ $todo->title }}
            </p>
        </div>

        @if($todo->description)
            <div class="mb-6">
                <h3 class="text-gray-600 font-semibold mb-2">รายละเอียด:</h3>
                <p class="text-gray-700 whitespace-pre-line {{ $todo->completed ? 'line-through' : '' }}">
                    {{ $todo->description }}
                </p>
            </div>
        @endif

        <div class="mb-6">
            <h3 class="text-gray-600 font-semibold mb-2">ข้อมูลเพิ่มเติม:</h3>
            <div class="text-sm text-gray-600 space-y-1">
                <p>📅 สร้างเมื่อ: {{ $todo->created_at->format('d/m/Y H:i:s') }}</p>
                <p>🔄 อัพเดทล่าสุด: {{ $todo->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <div class="flex gap-3 pt-4 border-t">
            <a href="{{ route('todos.edit', $todo) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg">
                ✏️ แก้ไข
            </a>
            
            <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg">
                    {{ $todo->completed ? '↩️ ยกเลิกการทำเสร็จ' : '✅ ทำเสร็จแล้ว' }}
                </button>
            </form>

            <form action="{{ route('todos.destroy', $todo) }}" 
                  method="POST" 
                  class="inline"
                  onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบ Todo นี้?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg">
                    🗑️ ลบ
                </button>
            </form>

            <a href="{{ route('todos.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg ml-auto">
                ← กลับ
            </a>
        </div>
    </div>
</div>
@endsection
