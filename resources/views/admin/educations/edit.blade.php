@extends('admin.layouts.app')

@section('title', 'Edit Education')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Edit Education</h1>
    <a href="{{ route('admin.educations.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">← Back to list</a>
</div>

<div class="bg-white shadow rounded-lg border border-gray-100 p-6">
    <form action="{{ route('admin.educations.update', $education) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <label for="degree" class="block text-sm font-medium text-gray-700">Degree</label>
                <input type="text" name="degree" id="degree" value="{{ old('degree', $education->degree) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="institution" class="block text-sm font-medium text-gray-700">Institution</label>
                <input type="text" name="institution" id="institution" value="{{ old('institution', $education->institution) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="field_of_study" class="block text-sm font-medium text-gray-700">Field of Study</label>
                <input type="text" name="field_of_study" id="field_of_study" value="{{ old('field_of_study', $education->field_of_study) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="order" class="block text-sm font-medium text-gray-700">Display Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', $education->order) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Year</label>
                <input type="text" name="start_date" id="start_date" value="{{ old('start_date', $education->start_date) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">End Year</label>
                <input type="text" name="end_date" id="end_date" value="{{ old('end_date', $education->end_date) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Description / Honors</label>
                <textarea name="description" id="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">{{ old('description', $education->description) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-200">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Update Education
            </button>
        </div>
    </form>
</div>
@endsection
