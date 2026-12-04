<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="card-title mb-1">{{ $heading }}</h3>
                    <p class="text-muted mb-0">Choose the audience for this option. Each side uses its own chat layout.</p>
                </div>
                <a href="{{ route('admin.chat-quick-questions.index') }}" class="btn btn-secondary btn-sm">Back to Quick Questions</a>
            </div>
            <div class="card-body">
                <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($formMethod !== 'POST')
                        @method($formMethod)
                    @endif

                    <div class="form-group">
                        <label for="question">Quick question text <span class="text-danger">*</span></label>
                        <input type="text" id="question" name="question"
                            value="{{ old('question', $quickQuestion->question) }}"
                            class="form-control @error('question') is-invalid @enderror"
                            maxlength="255" required>
                        @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="display_scope">Show option on <span class="text-danger">*</span></label>
                        <select id="display_scope" name="display_scope"
                            class="form-control @error('display_scope') is-invalid @enderror" required>
                            @php($displayScope = old('display_scope', $quickQuestion->display_scope ?? 'both'))
                            <option value="player" {{ $displayScope === 'player' ? 'selected' : '' }}>Player chat only</option>
                            <option value="admin" {{ $displayScope === 'admin' ? 'selected' : '' }}>Admin chat only</option>
                            <option value="both" {{ $displayScope === 'both' ? 'selected' : '' }}>Player and admin chat</option>
                        </select>
                        <small class="form-text text-muted">The player and admin use different layouts for the same option.</small>
                        @error('display_scope') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="sort_order">Display order</label>
                            <input type="number" id="sort_order" name="sort_order" min="0" max="9999"
                                value="{{ old('sort_order', $quickQuestion->sort_order ?? 0) }}"
                                class="form-control @error('sort_order') is-invalid @enderror">
                            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group col-md-4 d-flex align-items-center pt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                    class="custom-control-input"
                                    {{ old('is_active', $quickQuestion->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Show this tag in chat</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4 d-flex align-items-center pt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" id="auto_reply_enabled" name="auto_reply_enabled" value="1"
                                    class="custom-control-input"
                                    {{ old('auto_reply_enabled', $quickQuestion->auto_reply_enabled ?? false) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="auto_reply_enabled">Enable automatic reply</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="auto-reply-message-group">
                        <label for="auto_reply_message">Automatic reply / answer</label>
                        <textarea id="auto_reply_message" name="auto_reply_message" rows="5" maxlength="5000"
                            class="form-control @error('auto_reply_message') is-invalid @enderror"
                            placeholder="Enter the answer the player should receive...">{{ old('auto_reply_message', $quickQuestion->auto_reply_message) }}</textarea>
                        <small class="form-text text-muted">This answer is sent only when the player selects this option. Admin clicks never trigger it.</small>
                        @error('auto_reply_message') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <label for="image" class="mt-3">Automatic reply image</label>
                        <input type="file" id="image" name="image"
                            accept="image/*,.avif,.bmp,.heic,.heif,.tif,.tiff"
                            class="form-control-file @error('image') is-invalid @enderror">
                        <small class="form-text text-muted">Optional. This image is sent with the automatic reply to the player only. Image files up to 5 MB.</small>
                        @if ($quickQuestion->image_path)
                            <div class="current-quick-image">
                                <img src="{{ asset('public/' . ltrim($quickQuestion->image_path, '/')) }}" alt="Current automatic reply image">
                                <label class="custom-control custom-checkbox">
                                    <input type="checkbox" name="remove_image" value="1" class="custom-control-input">
                                    <span class="custom-control-label">Remove current reply image</span>
                                </label>
                            </div>
                        @endif
                        @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-success">{{ $submitLabel }}</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .current-quick-image { display: flex; align-items: center; gap: 14px; margin-top: 10px; }
    .current-quick-image img { width: 72px; height: 72px; object-fit: cover; border: 1px solid #dbe3ef; border-radius: 10px; }
</style>

<script>
    (function () {
        var checkbox = document.getElementById('auto_reply_enabled');
        var group = document.getElementById('auto-reply-message-group');
        var message = document.getElementById('auto_reply_message');

        function updateReplyState() {
            var enabled = checkbox && checkbox.checked;
            if (group) group.classList.toggle('d-none', !enabled);
            if (message) message.required = Boolean(enabled);
        }

        if (checkbox) {
            checkbox.addEventListener('change', updateReplyState);
            updateReplyState();
        }
    })();
</script>
