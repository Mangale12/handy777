<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="card-title mb-1">{{ $heading }}</h3>
                    <p class="text-muted mb-0">This text will appear as a small tag above the chat composer.</p>
                </div>
                <a href="{{ route('admin.chat-quick-questions.index') }}" class="btn btn-secondary btn-sm">Back to Quick Questions</a>
            </div>
            <div class="card-body">
                <form action="{{ $formAction }}" method="POST">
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

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="sort_order">Display order</label>
                            <input type="number" id="sort_order" name="sort_order" min="0" max="9999"
                                value="{{ old('sort_order', $quickQuestion->sort_order ?? 0) }}"
                                class="form-control @error('sort_order') is-invalid @enderror">
                            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group col-md-8 d-flex align-items-center pt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                    class="custom-control-input"
                                    {{ old('is_active', $quickQuestion->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Show this tag in chat</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">{{ $submitLabel }}</button>
                </form>
            </div>
        </div>
    </div>
</section>
