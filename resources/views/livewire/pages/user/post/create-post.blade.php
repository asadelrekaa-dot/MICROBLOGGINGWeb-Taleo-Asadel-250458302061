<div>
    <!-- Create Post Trigger -->
    <div 
        wire:click="openModal"
        class="bg-white rounded-xl shadow-sm border border-[#cdded6]
               p-4 cursor-pointer hover:bg-[#f1f7f4] transition"
    >
        <div class="flex items-center space-x-3">
            <img 
                src="{{ Auth::user()->profile_photo_path 
                    ? asset('storage/' . Auth::user()->profile_photo_path)
                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                alt="{{ Auth::user()->name }}"
                class="w-10 h-10 rounded-full object-cover flex-shrink-0"
            >

            <div class="flex-1 bg-[#f1f7f4] rounded-full px-4 py-2 text-[#4f6f64]">
                What's on your mind, {{ Auth::user()->name }}?
            </div>

            <button class="flex items-center space-x-2 text-[#4f6f64]
                           px-4 py-2 rounded-lg hover:bg-[#e6efe9] transition">
                <span class="text-sm font-medium">Photo</span>
            </button>
        </div>

        <div class="flex items-center justify-around mt-3 pt-3 border-t border-[#cdded6]">

        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
    <div 
        class="fixed inset-0 z-50 overflow-y-auto"
        x-data="{ show: @entangle('showModal') }"
        x-show="show"
        x-transition.opacity
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-black/40"
            wire:click="closeModal"
        ></div>

        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div 
                class="relative bg-white rounded-2xl shadow-xl
                       w-full max-w-2xl max-h-[90vh]
                       flex flex-col border border-[#cdded6]"
                @click.stop
            >
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b border-[#cdded6]">
                    <h3 class="text-lg font-semibold text-[#2f4f46]">
                        Create Post
                    </h3>
                    <button 
                        wire:click="closeModal"
                        class="text-[#7b8f76] hover:text-[#2f4f46] transition"
                    >
                        ✕
                    </button>
                </div>

                <!-- Form -->
                <form wire:submit.prevent="submitPost" class="flex-1 flex flex-col overflow-hidden">
                    <!-- User Info -->
                    <div class="p-4 border-b border-[#cdded6]">
                        <div class="flex items-center space-x-3">
                            <img 
                                src="{{ Auth::user()->profile_photo_path 
                                    ? asset('storage/' . Auth::user()->profile_photo_path)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                                class="w-10 h-10 rounded-full object-cover"
                            >
                            <div>
                                <h4 class="font-semibold text-[#2f4f46]">
                                    {{ Auth::user()->name }}
                                </h4>
                                <span class="text-xs text-gray-500">Public</span>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-4">
                        <textarea 
                            wire:model="content"
                            rows="6"
                            placeholder="What's on your mind, {{ Auth::user()->name }}?"
                            class="w-full px-0 py-2 resize-none border-0
                                   focus:ring-0 text-lg
                                   text-[#2f4f46]
                                   placeholder-[#7b8f76]"
                        ></textarea>

                        @error('content')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <span class="text-xs text-gray-500">
                            {{ strlen($content) }}/5000
                        </span>

                        @if($imagePreview)
                            <div class="relative rounded-xl overflow-hidden border border-[#cdded6]">
                                <img src="{{ $imagePreview }}" class="w-full max-h-96 object-cover">
                                <button 
                                    type="button"
                                    wire:click="removeImage"
                                    class="absolute top-2 right-2 bg-white rounded-full
                                           p-2 shadow hover:bg-[#f1f7f4]"
                                >
                                    ✕
                                </button>
                            </div>
                        @endif

                        @error('image')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Add to Post -->
                        <div class="border border-[#cdded6] rounded-xl p-3 bg-[#f4f7f5]">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-[#4f6f64]">
                                    Add to your post
                                </span>
                                <label class="cursor-pointer p-2 rounded-full hover:bg-[#e6efe9]">
                                    <input type="file" wire:model="image" accept="image/*" class="hidden">
                                    <span class="text-[#4f6f64] text-sm font-medium">Upload image</span>
                                </label>
                            </div>
                        </div>

                        <!-- Upload Progress -->
                        <div wire:loading wire:target="image" class="text-sm text-[#4f6f64]">
                            Uploading image…
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="p-4 border-t border-[#cdded6]">
                        <button 
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full py-3 rounded-xl
                                   bg-[#4f6f64] text-white
                                   hover:bg-[#3f5f55]
                                   transition font-semibold"
                        >
                            <span wire:loading.remove>Post</span>
                            <span wire:loading>Posting…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
