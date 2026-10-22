<form action="{{ $blog ? route('admin.blog.update', $blog->slug) : route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="grid items-start gap-6 xl:grid-cols-3">
    @csrf
    <section class="admin-panel xl:col-span-2" aria-labelledby="content-heading">
        <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800"><h2 id="content-heading" class="text-lg font-semibold text-gray-900 dark:text-white">Blog content</h2><p class="mt-1 text-sm text-gray-500">Give your story a clear title and make it your own.</p></div>
        <div class="space-y-6 p-6">
            @if($errors->any())<div role="alert" class="rounded-lg bg-error-50 p-3 text-sm text-error-700 dark:bg-error-950 dark:text-error-200">Please correct the highlighted fields and try again.</div>@endif
            @foreach(['title' => ['Title', 'Give your blog a title'], 'slug' => ['Slug', 'your-blog-url'], 'intro' => ['Introduction', 'A short introduction for your readers']] as $name => [$label, $placeholder])
                <div><label for="{{ $name }}" class="admin-label">{{ $label }} <span class="text-error-500">*</span></label><input id="{{ $name }}" name="{{ $name }}" type="text" class="admin-input" value="{{ old($name, $blog?->$name) }}" placeholder="{{ $placeholder }}" required maxlength="255" aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" @error($name) aria-describedby="{{ $name }}-error" @enderror>@if($name === 'slug')<p class="mt-1.5 text-xs text-gray-400">Use letters, numbers, dashes or underscores. This is your blog's URL.</p>@endif @error($name)<p id="{{ $name }}-error" class="admin-error">{{ $message }}</p>@enderror</div>
            @endforeach
            <div><label for="body" class="admin-label">Content <span class="text-error-500">*</span></label><textarea id="body" name="body" rows="14" class="admin-input resize-y leading-7" placeholder="Start writing your story…" required aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}" @error('body') aria-describedby="body-error" @enderror>{{ old('body', $blog?->body) }}</textarea>@error('body')<p id="body-error" class="admin-error">{{ $message }}</p>@enderror</div>
        </div>
    </section>
    <div class="space-y-6">
        <section class="admin-panel" aria-labelledby="details-heading">
            <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800"><h2 id="details-heading" class="font-semibold text-gray-900 dark:text-white">Blog details</h2></div>
            <div class="space-y-6 p-6">
                <div><label for="category_id" class="admin-label">Category <span class="text-error-500">*</span></label><select id="category_id" name="category_id" class="admin-input dark:bg-gray-900" required aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}" @error('category_id') aria-describedby="category_id-error" @enderror><option value="">Select a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $blog?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<p id="category_id-error" class="admin-error">{{ $message }}</p>@enderror @if($categories->isEmpty())<p class="mt-2 text-sm text-gray-500">No categories available yet.</p>@endif</div>
                <div x-data="imagePreview(@js($blog?->img ? asset('storage/'.$blog->img) : ''))">
                    <label for="img" class="admin-label">Featured image @unless($blog)<span class="text-error-500">*</span>@endunless</label>
                    <div class="mb-3 overflow-hidden rounded-lg border border-dashed border-gray-300 bg-gray-50 dark:border-gray-700 dark:bg-gray-950">
                        <template x-if="preview"><img :src="preview" alt="Featured image preview" class="aspect-video w-full object-cover"></template>
                        <div x-show="!preview" class="flex aspect-video flex-col items-center justify-center gap-2 text-gray-400"><x-admin.icon name="image" class="size-9"/><span class="text-xs">Add an image to your story</span></div>
                    </div>
                    <input @change="update($event)" id="img" name="img" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="admin-input p-2 text-xs file:mr-2 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-primary" @required(!$blog) aria-invalid="{{ $errors->has('img') ? 'true' : 'false' }}" @error('img') aria-describedby="img-error" @enderror>
                    <p class="mt-2 text-xs leading-5 text-gray-400">JPG, PNG, WebP or GIF. Up to 2 MB. {{ $blog ? 'Leave empty to keep the current image.' : '' }}</p>
                    @error('img')<p id="img-error" class="admin-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>
        <div class="admin-panel p-6"><p class="mb-4 text-sm leading-6 text-gray-500">{{ $blog ? 'Your changes will appear on the website as soon as you save.' : 'Ready to share? Your blog will appear on the website after you create it.' }}</p><button type="submit" class="admin-button admin-button-primary w-full" @disabled($categories->isEmpty())><x-admin.icon :name="$blog ? 'check' : 'plus'"/>{{ $blog ? 'Save changes' : 'Create blog' }}</button><a href="{{ route('admin.index') }}" class="admin-button mt-2 w-full text-gray-500">Cancel</a></div>
    </div>
</form>
