<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label for="title">Title <span style="color:var(--danger);">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" required>
        @error('title')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="content">Content / Message <span style="color:var(--danger);">*</span></label>
        <textarea id="content" name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
        @error('content')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="category">Category <span style="color:var(--danger);">*</span></label>
        <select id="category" name="category" required>
            <option value="">Select category</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $announcement->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="publish_date">Publish Date <span style="color:var(--danger);">*</span></label>
        <input type="date" id="publish_date" name="publish_date"
               value="{{ old('publish_date', $announcement->publish_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        @error('publish_date')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="image">Image (optional)</label>
        @if ($announcement->image)
            <p><img src="{{ asset('storage/'.$announcement->image) }}" alt="" class="thumb" style="max-height:120px;"></p>
        @endif
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
        @error('image')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary btn-lg">{{ $submitLabel }}</button>
</form>
