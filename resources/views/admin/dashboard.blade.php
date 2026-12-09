@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
    <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors">
        🌐 View Public CV Site ↗
    </a>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3 text-white font-bold">👤</div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Profile Status</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ $profile ? 'Configured' : 'Missing' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-5 py-3">
            <a href="{{ route('admin.profile.edit') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Edit profile →</a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3 text-white font-bold">💼</div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Work Experiences</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ $experienceCount }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-5 py-3">
            <a href="{{ route('admin.experiences.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Manage experiences →</a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-md p-3 text-white font-bold">🎓</div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Education Degrees</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ $educationCount }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-5 py-3">
            <a href="{{ route('admin.educations.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Manage education →</a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-500 rounded-md p-3 text-white font-bold">⚡</div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Technical Skills</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ $skillCount }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-5 py-3">
            <a href="{{ route('admin.skills.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Manage skills →</a>
        </div>
    </div>
</div>

<!-- Quick Overview Card -->
@if($profile)
<div class="bg-white shadow rounded-lg border border-gray-100 p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Current Profile Summary</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
        <div><strong class="text-gray-900">Name:</strong> {{ $profile->name }}</div>
        <div><strong class="text-gray-900">Headline:</strong> {{ $profile->headline }}</div>
        <div><strong class="text-gray-900">Email:</strong> {{ $profile->email }}</div>
        <div><strong class="text-gray-900">Location:</strong> {{ $profile->location }}</div>
    </div>
</div>
@endif
@endsection
