<x-admin.layout title="Create blog" description="Turn your next idea into a story worth sharing.">
    <x-slot:actions><a href="{{ route('admin.index') }}" class="admin-button admin-button-secondary">Back to blogs</a></x-slot:actions>
    @include('Admin.partials.form', ['blog' => null])
</x-admin.layout>
