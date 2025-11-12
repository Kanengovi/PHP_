<div class="form-group">
  <label>Tiêu đề</label>
  <input name="title" value="{{ old('title',$book->title) }}" class="form-control">
  @error('title')<small class="text-danger">{{ $message }}</small>@enderror
</div>
<div class="form-group">
  <label>Tác giả</label>
  <input name="author" value="{{ old('author',$book->author) }}" class="form-control">
  @error('author')<small class="text-danger">{{ $message }}</small>@enderror
</div>
<div class="form-group">
  <label>Năm xuất bản</label>
  <input name="year" value="{{ old('year',$book->year) }}" class="form-control">
  @error('year')<small class="text-danger">{{ $message }}</small>@enderror
</div>
<div class="form-group">
  <label>Mô tả</label>
  <textarea name="description" rows="4" class="form-control">{{ old('description',$book->description) }}</textarea>
  @error('description')<small class="text-danger">{{ $message }}</small>@enderror
</div>
