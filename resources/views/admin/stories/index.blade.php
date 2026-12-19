@extends('admin.layout')

@section('title', 'Driver stories | Kaypee Motors')

@section('content')
    @php
        $editing = $errors->any() ? (int) old('story_id') : 0;
    @endphp
    <div class="mx-auto max-w-[1100px] space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Shown on the home, story and vehicle pages</p>
                <h1 class="mt-1 font-display text-5xl leading-none uppercase">Driver stories</h1>
            </div>
            <button type="button" data-open-story class="inline-flex items-center gap-1.5 rounded-full bg-accent px-5 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                New story
            </button>
        </div>

        @if ($stories->isEmpty())
            <div class="rounded-2xl border bg-card px-6 py-16 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-muted-foreground" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h8"/><path d="M8 13h6"/></svg>
                <h2 class="mt-4 font-display text-2xl uppercase">No driver stories yet</h2>
                <p class="mt-1 text-muted-foreground">Add a quote from a happy driver. It stays a draft until you publish it.</p>
                <button type="button" data-open-story class="mt-5 rounded-full bg-accent px-5 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase">Add the first story</button>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($stories as $story)
                    <div class="flex flex-wrap items-center gap-4 rounded-2xl border bg-card p-4">
                        <div class="flex flex-col gap-1">
                            <form method="POST" action="{{ route('admin.stories.move', $story) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="direction" value="up">
                                <button type="submit" aria-label="Move up" class="grid size-7 place-items-center rounded-full hover:bg-secondary disabled:opacity-30" @disabled($loop->first)>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.stories.move', $story) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="direction" value="down">
                                <button type="submit" aria-label="Move down" class="grid size-7 place-items-center rounded-full hover:bg-secondary disabled:opacity-30" @disabled($loop->last)>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down" aria-hidden="true"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                                </button>
                            </form>
                        </div>

                        @if ($story->photo_path)
                            <img src="{{ Storage::url($story->photo_path) }}" alt="" class="size-20 rounded-xl object-cover">
                        @else
                            <span class="grid size-20 place-items-center rounded-xl bg-secondary text-muted-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                            </span>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-display text-xl tracking-wide uppercase">{{ $story->name }}</p>
                                @if ($story->vehicle)
                                    <span class="rounded-full bg-secondary px-2.5 py-1 text-[11px] font-bold tracking-wider uppercase">{{ $story->vehicle->name }}</span>
                                @endif
                                @if ($story->role_or_company)
                                    <span class="text-sm text-muted-foreground">{{ $story->role_or_company }}</span>
                                @endif
                            </div>
                            <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">“{{ $story->quote }}”</p>
                        </div>

                        <form method="POST" action="{{ route('admin.stories.publish', $story) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <span class="text-xs font-bold tracking-wider uppercase {{ $story->published ? 'text-foreground' : 'text-muted-foreground' }}">{{ $story->published ? 'Published' : 'Draft' }}</span>
                            <button type="submit" role="switch" aria-checked="{{ $story->published ? 'true' : 'false' }}" aria-label="Toggle published" class="relative h-6 w-11 rounded-full transition-colors {{ $story->published ? 'bg-[#2fa866]' : 'bg-border' }}">
                                <span class="absolute top-0.5 size-5 rounded-full bg-white transition-all {{ $story->published ? 'left-[22px]' : 'left-0.5' }}"></span>
                            </button>
                        </form>

                        @php
                            $storyData = [
                                'id' => $story->id,
                                'name' => $story->name,
                                'role_or_company' => $story->role_or_company,
                                'vehicle_id' => $story->vehicle_id,
                                'quote' => $story->quote,
                                'body' => $story->body,
                                'photo' => $story->photo_path ? Storage::url($story->photo_path) : null,
                            ];
                        @endphp
                        <button type="button" data-edit-story="{{ json_encode($storyData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}" aria-label="Edit story" class="grid size-9 place-items-center rounded-full bg-secondary hover:bg-border">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil" aria-hidden="true"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                        </button>

                        <form method="POST" action="{{ route('admin.stories.destroy', $story) }}" onsubmit="return confirm('Delete this story? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Delete story" class="grid size-9 place-items-center rounded-full bg-secondary text-destructive hover:bg-border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <dialog id="story-dialog" class="w-[calc(100%-2rem)] max-w-xl rounded-2xl p-0 backdrop:bg-black/40">
        <form method="POST" action="{{ route('admin.stories.store') }}" enctype="multipart/form-data" class="max-h-[90vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="_method" value="POST" data-story-method>
            <input type="hidden" name="story_id" value="{{ old('story_id') }}" data-story-id>

            <div class="flex items-start justify-between gap-4 border-b px-6 py-4">
                <h2 class="font-display text-2xl uppercase" data-story-title>{{ $editing ? 'Edit story' : 'New story' }}</h2>
                <button type="button" data-close-story aria-label="Close" class="grid size-8 place-items-center rounded-full hover:bg-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <div class="space-y-5 px-6 py-5">
                @if ($errors->any())
                    <div class="rounded-xl bg-destructive/10 px-4 py-3 text-sm text-destructive">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <p class="text-sm font-semibold">Photo (optional)</p>
                    <div class="mt-2 flex items-center gap-4">
                        <img src="" alt="" class="hidden size-20 rounded-xl object-cover ring-1 ring-border" data-photo-preview>
                        <div class="grid size-20 place-items-center rounded-xl bg-secondary text-muted-foreground" data-photo-placeholder>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image-plus" aria-hidden="true"><path d="M16 5h6"/><path d="M19 2v6"/><path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/><circle cx="9" cy="9" r="2"/></svg>
                        </div>
                        <div class="space-y-2">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-secondary px-4 py-2 text-xs font-bold tracking-wider uppercase hover:bg-border">
                                <span data-photo-label>Upload photo</span>
                                <input type="file" name="photo" accept="image/*" class="sr-only" data-photo-input>
                            </label>
                            <label class="flex items-center gap-2 text-xs">
                                <input type="checkbox" name="remove_photo" value="1" class="size-4 rounded border-input" data-photo-remove>
                                Remove photo
                            </label>
                            <p class="text-xs text-muted-foreground">JPG, PNG or WebP, under 5 MB.</p>
                        </div>
                    </div>
                </div>

                <label class="block text-sm font-semibold">Driver name
                    <input name="name" type="text" value="{{ old('name') }}" placeholder="Amina Juma" maxlength="80" required class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-4">
                </label>

                <label class="block text-sm font-semibold">Role or company
                    <input name="role_or_company" type="text" value="{{ old('role_or_company') }}" placeholder="Fleet manager, Msasani Deliveries" maxlength="120" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-4">
                </label>

                <label class="block text-sm font-semibold">Vehicle
                    <select name="vehicle_id" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-4">
                        <option value="">No specific vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" @selected((int) old('vehicle_id') === $vehicle->id)>{{ $vehicle->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block text-sm font-semibold">Quote
                    <textarea name="quote" rows="3" maxlength="280" required data-quote placeholder="Charging at home costs me less than a week of petrol used to." class="mt-1 w-full rounded-xl border border-input bg-background px-4 py-3">{{ old('quote') }}</textarea>
                    <span class="mt-1 block text-right text-xs text-muted-foreground" data-quote-count>0/280</span>
                </label>

                <label class="block text-sm font-semibold">Full story (optional)
                    <textarea name="body" rows="5" maxlength="3000" placeholder="How they use the vehicle day to day, what changed after switching..." class="mt-1 w-full rounded-xl border border-input bg-background px-4 py-3">{{ old('body') }}</textarea>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 border-t px-6 py-4">
                <button type="button" data-close-story class="rounded-full px-4 py-2.5 text-xs font-bold tracking-wider uppercase hover:bg-secondary">Cancel</button>
                <button type="submit" class="rounded-full bg-accent px-5 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase"><span data-story-submit>{{ $editing ? 'Save changes' : 'Add story' }}</span></button>
            </div>
        </form>
    </dialog>

    <script>
        (function () {
            var dialog = document.getElementById("story-dialog");
            if (!dialog) return;
            var form = dialog.querySelector("form");
            var method = form.querySelector("[data-story-method]");
            var idField = form.querySelector("[data-story-id]");
            var title = form.querySelector("[data-story-title]");
            var submitLabel = form.querySelector("[data-story-submit]");
            var fileInput = form.querySelector("[data-photo-input]");
            var preview = form.querySelector("[data-photo-preview]");
            var placeholder = form.querySelector("[data-photo-placeholder]");
            var photoLabel = form.querySelector("[data-photo-label]");
            var removePhoto = form.querySelector("[data-photo-remove]");
            var quote = form.querySelector("[data-quote]");
            var quoteCount = form.querySelector("[data-quote-count]");

            function setPhoto(url) {
                if (url) {
                    preview.src = url;
                    preview.classList.remove("hidden");
                    placeholder.classList.add("hidden");
                    photoLabel.textContent = "Replace photo";
                    removePhoto.parentElement.classList.remove("hidden");
                } else {
                    preview.src = "";
                    preview.classList.add("hidden");
                    placeholder.classList.remove("hidden");
                    photoLabel.textContent = "Upload photo";
                    removePhoto.checked = false;
                    removePhoto.parentElement.classList.add("hidden");
                }
            }

            function setQuoteCount() {
                quoteCount.textContent = quote.value.length + "/280";
            }

            function openStory(story, fallback) {
                form.reset();
                setPhoto(story && story.photo ? story.photo : null);
                if (story) {
                    form.action = "{{ url('/admin/stories') }}/" + story.id;
                    method.value = "PUT";
                    idField.value = story.id;
                    title.textContent = "Edit story";
                    submitLabel.textContent = "Save changes";
                    form.querySelector('[name="name"]').value = story.name || "";
                    form.querySelector('[name="role_or_company"]').value = story.role_or_company || "";
                    form.querySelector('[name="vehicle_id"]').value = story.vehicle_id || "";
                    form.querySelector('[name="quote"]').value = story.quote || "";
                    form.querySelector('[name="body"]').value = story.body || "";
                } else {
                    form.action = "{{ route('admin.stories.store') }}";
                    method.value = "POST";
                    idField.value = "";
                    title.textContent = "New story";
                    submitLabel.textContent = "Add story";
                    if (fallback) {
                        ["name", "role_or_company", "vehicle_id", "quote", "body"].forEach(function (key) {
                            var field = form.querySelector('[name="' + key + '"]');
                            if (field) field.value = fallback[key] || "";
                        });
                    }
                }
                setQuoteCount();
                dialog.showModal();
            }

            document.querySelectorAll("[data-open-story]").forEach(function (button) {
                button.addEventListener("click", function () { openStory(null); });
            });
            document.querySelectorAll("[data-edit-story]").forEach(function (button) {
                button.addEventListener("click", function () { openStory(JSON.parse(button.dataset.editStory)); });
            });
            document.querySelectorAll("[data-close-story]").forEach(function (button) {
                button.addEventListener("click", function () { dialog.close(); });
            });

            fileInput.addEventListener("change", function () {
                var file = fileInput.files && fileInput.files[0];
                if (!file) return;
                if (!file.type.startsWith("image/")) { alert("Choose an image file (JPG, PNG or WebP)"); fileInput.value = ""; return; }
                if (file.size > 5 * 1024 * 1024) { alert("Photos must be under 5 MB"); fileInput.value = ""; return; }
                setPhoto(URL.createObjectURL(file));
            });
            removePhoto.addEventListener("change", function () {
                if (removePhoto.checked) setPhoto(null);
            });
            quote.addEventListener("input", setQuoteCount);

            @if ($errors->any())
                openStory({{ $editing ? 'null' : 'null' }}, @json(old()));
            @endif
        })();
    </script>
@endsection
