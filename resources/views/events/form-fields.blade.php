<label>Název <input type="text" name="title" value="{{ old('title', $event->title ?? '') }}" required></label>
@error('title') <p class="error">{{ $message }}</p> @enderror
<label>Místo <input type="text" name="location" value="{{ old('location', $event->location ?? '') }}" required></label>
@error('location') <p class="error">{{ $message }}</p> @enderror
<label>Začátek <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" required></label>
@error('starts_at') <p class="error">{{ $message }}</p> @enderror
<label>Kapacita <input type="number" name="capacity" min="1" value="{{ old('capacity', $event->capacity ?? 20) }}" required></label>
@error('capacity') <p class="error">{{ $message }}</p> @enderror
<label><input type="hidden" name="published" value="0"><input type="checkbox" name="published" value="1" @checked(old('published', $event->published ?? false))> Publikovat</label>
