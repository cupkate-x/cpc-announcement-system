{{--
  Shared form partial – used by both create.blade.php and edit.blade.php
  Variables expected:
    $announcement  – model instance (new or existing)
    $categories    – array of valid category strings
    $formAction    – route URL (action attribute)
    $formMethod    – 'POST' or 'PUT'
    $submitLabel   – button label string
--}}

<form method="POST" action="{{ $formAction }}" class="announcement-form">
    @csrf
    @if($formMethod === 'PUT') @method('PUT') @endif

    {{-- ── Title ──────────────────────────────────────────────────────── --}}
    <div class="form-group">
        <label for="title">
            Title <span class="required">*</span>
        </label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $announcement->title ?? '') }}"
            placeholder="Enter a clear, concise title…"
            maxlength="255"
            class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
        />
        @error('title')
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
        @enderror
        <span class="field-hint">Min. 5 characters · Max. 255 characters</span>
    </div>

    {{-- ── Category ─────────────────────────────────────────────────── --}}
    <div class="form-group">
        <label>Category <span class="required">*</span></label>
        <div class="category-options">
            @foreach($categories as $cat)
                <label class="category-radio {{ strtolower($cat) }}">
                    <input
                        type="radio"
                        name="category"
                        value="{{ $cat }}"
                        {{ old('category', $announcement->category ?? '') === $cat ? 'checked' : '' }}
                    />
                    <span class="category-radio-box">
                        @if($cat === 'Event') <i class="fa-solid fa-calendar-days"></i>
                        @elseif($cat === 'News') <i class="fa-solid fa-newspaper"></i>
                        @else <i class="fa-solid fa-bell"></i>
                        @endif
                        {{ $cat }}
                    </span>
                </label>
            @endforeach
        </div>
        @error('category')
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
        @enderror
    </div>

    {{-- ── Content ──────────────────────────────────────────────────── --}}
    <div class="form-group">
        <label for="content">
            Content <span class="required">*</span>
        </label>
        <textarea
            id="content"
            name="content"
            rows="8"
            placeholder="Write the full announcement content here…"
            class="form-control {{ $errors->has('content') ? 'is-invalid' : '' }}"
        >{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content')
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
        @enderror
        <span class="field-hint">Min. 20 characters</span>
    </div>

    {{-- ── Published At ─────────────────────────────────────────────── --}}
    <div class="form-group">
        <label for="published_at">
            Publish Date <span class="optional">(optional)</span>
        </label>
        <input
            type="datetime-local"
            id="published_at"
            name="published_at"
            value="{{ old('published_at', isset($announcement->published_at) ? $announcement->published_at?->format('Y-m-d\TH:i') : '') }}"
            class="form-control {{ $errors->has('published_at') ? 'is-invalid' : '' }}"
        />
        @error('published_at')
            <span class="field-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
        @enderror
        <span class="field-hint">Leave blank to publish immediately</span>
    </div>

    {{-- ── Highlight Toggle ─────────────────────────────────────────── --}}
    <div class="form-group">
        <label class="toggle-label">
            <div class="toggle-switch">
                <input
                    type="checkbox"
                    name="is_highlighted"
                    value="1"
                    id="is_highlighted"
                    {{ old('is_highlighted', $announcement->is_highlighted ?? false) ? 'checked' : '' }}
                />
                <span class="toggle-slider"></span>
            </div>
            <div class="toggle-text">
                <span class="toggle-title">
                    <i class="fa-solid fa-star"></i> Highlight this announcement
                </span>
                <span class="toggle-hint">Highlighted posts appear in the featured banner and dashboard pin.</span>
            </div>
        </label>
    </div>

    {{-- ── Submit Row ───────────────────────────────────────────────── --}}
    <div class="form-actions">
        <a href="{{ route('announcements.index') }}" class="btn btn-outline">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> {{ $submitLabel }}
        </button>
    </div>
</form>
