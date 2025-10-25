<x-ui.layout :title="'Create News - MyNewsApp'">
    @push('styles')
        <!-- Include stylesheet -->
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    @endpush

    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.my-menu') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Create new News</h1>
        <div class="w-10"></div>
    </header>

    {{-- form create --}}
    <form id="post-form" action="{{ route('frontend.my-menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <section class="p-4">
            <!-- Cover photo upload -->
            <div id="coverPhotoBox"
                class="relative border-2 border-dashed border-gray-300 rounded-xl h-36 mb-6 flex flex-col justify-center items-center cursor-pointer hover:border-[#151924] transition">
                <div class="text-[#151924] font-semibold text-xl select-none">+</div>
                <span class="text-gray-400 text-sm select-none">Add Cover Photo</span>
                <input id="coverPhotoInput" type="file" accept="image/*" name="image"
                    class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer rounded-xl"
                    aria-label="Add Cover Photo" />
            </div>

            <!-- Preview box -->
            <div id="coverPhotoPreviewBox" class="relative rounded-xl mb-6 hidden">
                <img id="coverPhotoPreview" class="rounded-xl w-full h-36 object-cover" />
                <button type="button" id="editCoverPhotoBtn" aria-label="Edit Cover Photo"
                    class="absolute bottom-3 right-3 bg-[#151924] hover:bg-white text-white hover:text-[#151924] p-2 rounded-xl shadow-lg focus:outline-none focus:ring-2 focus:ring-gray-300 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 1 1 3.536 3.536L10 16l-4 1 1-4 7.732-7.732z" />
                    </svg>
                </button>
            </div>

            <h2 id="newsDetailsLabel" class="font-semibold text-gray-900 mb-3">News Details</h2>

            <!-- Title input -->
            <label for="title" class="block mb-1 text-sm font-medium text-gray-700 ml-1">
                Title<span class="text-red-500">*</span>
            </label>
            <input type="text" id="title" name="title" autocomplete="off" placeholder="Title"
                value="{{ old('title') }}"
                class="w-full rounded-lg border px-4 py-2 placeholder:text-gray-300 focus:border-[#151924] focus:ring-1 focus:ring-[#151924] mb-1 transition outline-none @error('title') border-red-500 @enderror"
                required />
            @error('title')
                <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
            @enderror

            <!-- Category select -->
            <div class="my-2">
                <label for="category_id" class="block mb-1 text-sm font-medium text-gray-700 ml-1">
                    Select Category<span class="text-red-500">*</span>
                </label>
                <select id="category_id" name="category_id" required
                    class="w-full rounded-lg border px-4 py-2 focus:border-[#151924] focus:ring-1 focus:ring-[#151924] mb-1 outline-none @error('category_id') border-red-500 @enderror">
                    <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>--Select Category--
                    </option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
                @enderror
            </div>

            <!-- Body textarea -->
            <label for="body" class="block mb-1 text-sm font-medium text-gray-700 ml-1">
                Add News/Article<span class="text-red-500">*</span>
            </label>
            <textarea id="body" name="body" rows="6" placeholder="Type News/Article Here ..."
                class="hidden w-full rounded-xl border px-4 py-3 placeholder:text-gray-300 resize-y focus:border-[#151924] focus:ring-1 focus:ring-[#151924] outline-none transition mb-1 @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>

            <!-- Create the editor container -->
            <div class="bg-white" id="editor">
            </div>
            @error('body')
                <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
            @enderror

            <!-- Tags -->
            <div class="my-2">
                <label for="tagsInput" class="block mb-1 text-sm font-medium text-gray-700 ml-1">Add Tag</label>
                <input type="text" id="tagsInput" autocomplete="off" placeholder="Tag"
                    class="w-full rounded-lg border px-4 py-2 placeholder:text-gray-300 focus:border-[#151924] focus:ring-1 focus:ring-[#151924] outline-none transition mb-1 @error('tags') border-red-500 @enderror" />

                <!-- tempat untuk menampilkan daftar tag -->
                <div id="tagsList" class="flex flex-wrap gap-2 mb-3"></div>

                <input type="hidden" name="tags" id="tagsHidden" value="{{ old('tags') }}">
                @error('tags')
                    <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <!-- Submit Button -->
        <footer
            class="px-4 py-3 border-t border-gray-200 bg-white sticky bottom-0 inset-x-0 flex gap-4 items-center justify-between rounded-t-3xl shadow-inner">
            <div class="flex gap-3">
                <button id="savedBtn" aria-label="Saved Posts"
                    class="p-3 rounded-xl bg-[#151924] text-white hover:bg-white hover:text-[#151924] transition focus:outline-none focus:ring-2 focus:ring-[#151924]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 5v14l7-7 7 7V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2z" />
                    </svg>
                </button>
                <button id="scheduleBtn" aria-label="Schedule Post"
                    class="p-3 rounded-xl bg-[#151924] text-white hover:bg-white hover:text-[#151924] transition focus:outline-none focus:ring-2 focus:ring-[#151924]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3M16 7V3M4 11h16M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                    </svg>
                </button>
            </div>
            <button type="submit" id="publishBtn"
                class="px-12 py-3 rounded-lg bg-[#151924] text-white font-semibold border border-transparent hover:bg-white hover:text-[#151924] hover:border-[#151924] transition-shadow shadow-lg hover:shadow-xl focus:outline-none focus:ring-1 focus:ring-[#151924]">
                Publish
            </button>
        </footer>
    </form>

    @push('scripts')
        <!-- Include the Quill library -->
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
        <script>
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Type News/Article Here ...',
                modules: {
                    toolbar: {
                        container: [
                            [{
                                'header': [1, 2, false]
                            }],
                            ['bold', 'italic', 'underline'],
                            ['image', 'link'],
                            [{
                                'list': 'ordered'
                            }, {
                                'list': 'bullet'
                            }],
                            [{
                                'align': []
                            }],
                            ['clean']
                        ],
                        handlers: {
                            'image': imageHandler
                        }
                    }
                }
            });

            function imageHandler() {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.click();

                input.onchange = async () => {
                    const file = input.files[0];
                    if (file) {
                        const formData = new FormData();
                        formData.append('image', file);

                        try {
                            const response = await fetch('/upload-image', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content')
                                },
                                body: formData
                            });
                            const data = await response.json();
                            if (data.url) {
                                const range = quill.getSelection();
                                quill.insertEmbed(range.index, 'image', data.url);
                            }
                        } catch (err) {
                            console.error('Upload failed', err);
                        }
                    }
                };
            }

            const postForm = document.getElementById('post-form');
            const postBody = document.getElementById('body');

            // isi Quill jika ada old value
            document.addEventListener('DOMContentLoaded', () => {
                if (postBody.value) {
                    quill.root.innerHTML = postBody.value;
                }
            });

            // submit form
            postForm.addEventListener('submit', function(event) {
                event.preventDefault();
                postBody.value = quill.root.innerHTML;
                postForm.submit();
            })
        </script>

        {{-- Cover Photo --}}
        <script>
            const coverPhotoInput = document.getElementById("coverPhotoInput");
            const coverPhotoBox = document.getElementById("coverPhotoBox");
            const coverPhotoPreviewBox = document.getElementById("coverPhotoPreviewBox");
            const coverPhotoPreview = document.getElementById("coverPhotoPreview");
            const editCoverPhotoBtn = document.getElementById("editCoverPhotoBtn");

            coverPhotoInput.addEventListener("change", () => {
                const file = coverPhotoInput.files[0];
                if (file) {
                    const url = URL.createObjectURL(file);
                    coverPhotoPreview.src = url;
                    coverPhotoPreviewBox.classList.remove("hidden");
                    coverPhotoBox.classList.add("hidden");
                }
            });

            editCoverPhotoBtn.addEventListener("click", () => {
                coverPhotoInput.click();
            });

            // Tag management
            const tagsInput = document.getElementById("tagsInput");
            const tagsList = document.getElementById("tagsList");
            const tagsHidden = document.getElementById("tagsHidden");
            let tags = [];

            function renderTags() {
                tagsList.innerHTML = "";
                tagsHidden.value = tags.join(",");
                tags.forEach((tag, idx) => {
                    const tagEl = document.createElement("button");
                    tagEl.type = "button";
                    tagEl.className =
                        "border border-[#151924] text-[#151924] rounded px-3 py-1 text-xs flex items-center gap-2 hover:bg-white transition";
                    tagEl.textContent = tag;
                    const closeIcon = document.createElement("span");
                    closeIcon.innerHTML = "&#10005;";
                    closeIcon.className = "ml-1 cursor-pointer";
                    tagEl.appendChild(closeIcon);
                    closeIcon.addEventListener("click", () => {
                        tags.splice(idx, 1);
                        renderTags();
                    });
                    tagsList.appendChild(tagEl);
                });
            }

            tagsInput.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === ",") {
                    e.preventDefault();
                    const val = tagsInput.value.trim().toLowerCase();
                    if (val && !tags.includes(val)) {
                        tags.push(val);
                        renderTags();
                    }
                    tagsInput.value = "";
                }
            });
        </script>
    @endpush
</x-ui.layout>
