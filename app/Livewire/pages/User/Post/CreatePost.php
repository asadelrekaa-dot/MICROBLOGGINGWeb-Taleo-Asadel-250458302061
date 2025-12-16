<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CreatePost extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $content = '';
    public $image;
    public $imagePreview;

    protected $rules = [
        'content' => 'required|string|max:5000',
        'image' => 'nullable|image|max:5120', // max 5MB
    ];

    protected $messages = [
        'content.required' => 'Post content cannot be empty.',
        'content.max' => 'Post content is too long (max 5000 characters).',
        'image.image' => 'File must be an image.',
        'image.max' => 'Image size cannot exceed 5MB.',
    ];

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:5120',
        ]);

        if ($this->image) {
            $this->imagePreview = $this->image->temporaryUrl();
        }
    }

    public function removeImage()
    {
        $this->image = null;
        $this->imagePreview = null;
    }

    public function submitPost()
{
    $this->validate();

    $imagePath = null;

    if ($this->image) {
        // Generate nama file yang lebih readable
        $filename = time() . '_' . uniqid() . '.' . $this->image->getClientOriginalExtension();
        $imagePath = $this->image->storeAs('posts', $filename, 'public');
    }

    Post::create([
        'user_id' => Auth::id(),
        'content' => $this->content,
        'image' => $imagePath, // Akan tersimpan: posts/1234567890_abc123.jpg
    ]);

    $this->closeModal();
    $this->dispatch('post-created');

    session()->flash('sweet-alert', [
        'icon' => 'success',
        'title' => 'Post Created!',
        'text' => 'Your post has been published successfully.'
    ]);
}

    public function resetForm()
    {
        $this->content = '';
        $this->image = null;
        $this->imagePreview = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.pages.user.post.create-post');
    }
}