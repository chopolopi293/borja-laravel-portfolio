@extends('layout')

@section('content')
<div class="container py-5">
    <h2>Edit {{ ucfirst($page->name) }} Page</h2>

    <form action="{{ route('admin.pages.update', $page->name) }}" method="POST">
        @csrf
        <textarea id="editor" name="content">{{ $page->content }}</textarea>
        <button class="btn btn-success mt-3">Save Changes</button>
    </form>
</div>
@endsection

@section('scripts')
<!-- Load TinyMCE from Tiny Cloud with your valid API key -->
<script src="https://cdn.tiny.cloud/1/riu0adgkkael2841ju5d15pj57fusb3bmrqmz0ee7u3c3zv0/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<script>
function initTinyMCE(callback) {
    tinymce.init({
        selector: '#editor',
        height: 600,
        plugins: [
            'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
            'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen',
            'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents',
            'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Admin',
        mergetags_list: [
            { value: 'First.Name', title: 'First Name' },
            { value: 'Email', title: 'Email' },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
        uploadcare_public_key: '92aa48a267ed667b21fc',
        images_upload_url: '{{ route("admin.pages.uploadImage") }}',
        automatic_uploads: true,
        setup: function(editor) {
            editor.on('init', function() {
                if (callback) callback();
            });
        },
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("admin.pages.uploadImage") }}');
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

            var formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());

            xhr.onload = function() {
                try {
                    var json = JSON.parse(xhr.responseText);
                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                } catch (e) {
                    failure('JSON parse error: ' + e.message);
                }
            };
            xhr.send(formData);
        }
    });
}

window.addEventListener("load", () => {
    const editor = document.querySelector('#editor');
    const mainContent = document.getElementById("main-content");

    if (editor) {
        initTinyMCE(() => { mainContent.style.opacity = 1; });
    } else {
        mainContent.style.opacity = 1;
    }
});
</script>
@endsection
