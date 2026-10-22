<x-admin.layout title="Edit blog" description="Refine your story and keep your content up to date.">
    <x-slot:actions><a href="{{ route('admin.index') }}" class="admin-button admin-button-secondary">Back to blogs</a></x-slot:actions>
    @include('Admin.partials.form')
</x-admin.layout>
