@extends('backend.layouts.master')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h4 class="card-title">Create Banner</h4>
            </div>
            <div class="mt-1 col-md-6 text-end">
                <a class="btn btn-primary" href="{{ route('banners.index') }}">
                    <i class="bi bi-list"></i> Banner List
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="py-3 card-body">
            <div class="row">
                <div class="col-md-8 offset-md-2">

                    {{-- Title --}}
                    <div class="mb-2 form-group">
                        <label class="form-label" for="title">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter Title"
                               value="{{ old('title') }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Small Title --}}
                    <div class="mb-2 form-group">
                        <label class="form-label" for="small_title">Small Title</label>
                        <textarea class="form-control" name="small_title" placeholder="Enter Small Title">{{ old('small_title') }}</textarea>
                        @error('small_title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="mb-3 form-group">
                        <label class="form-label" for="image">Banner Image</label>
                        <input type="file" class="form-control" name="image" id="banner_image_input" accept="image/*">
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                        <div class="mt-2">
                            <img id="banner_image_preview" src="" alt="Preview"
                                 style="display:none;width:200px;height:120px;object-fit:cover;
                                        border:1px solid #e5e5e5;border-radius:8px;">
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3 form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="py-3 text-center card-footer">
            <button type="submit" class="btn btn-primary">Save Banner</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('banner_image_input')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('banner_image_preview');
    if (file) {
        const reader = new FileReader();
        reader.onload = ev => {
            preview.src = ev.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});
</script>
@endpush
