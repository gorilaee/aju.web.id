@extends('admin.layouts.app')

@section('title', 'Edit Technical Skill')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Edit Technical Skill</h1>
    <a href="{{ route('admin.skills.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">← Back to list</a>
</div>

<div class="bg-white shadow rounded-lg border border-gray-100 p-6">
    <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Skill Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $skill->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                <input type="text" name="category" id="category" value="{{ old('category', $skill->category) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="proficiency" class="block text-sm font-medium text-gray-700">Proficiency (0 - 100)</label>
                <input type="number" name="proficiency" id="proficiency" value="{{ old('proficiency', $skill->proficiency) }}" min="0" max="100" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="order" class="block text-sm font-medium text-gray-700">Display Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', $skill->order) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-200">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Update Skill
            </button>
        </div>
    </form>
</div>
@endsection
