document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('.upload-form');
  const fileInput = document.getElementById('image');
  const fileNameLabel = document.getElementById('file-name');
  const submitBtn = form.querySelector('.submit-btn');

  // Create and insert image preview container below file upload
  let previewContainer = document.createElement('div');
  previewContainer.id = 'imagePreview';
  previewContainer.style.marginTop = '10px';
  previewContainer.style.display = 'none'; // Hidden initially
  previewContainer.style.textAlign = 'center';

  let previewImg = document.createElement('img');
  previewImg.id = 'previewImg';
  previewImg.style.maxWidth = '100%';
  previewImg.style.maxHeight = '200px';
  previewImg.style.borderRadius = '12px';
  previewImg.style.boxShadow = '0 0 12px rgba(0,191,255,0.3)';
  previewContainer.appendChild(previewImg);

  fileInput.parentNode.appendChild(previewContainer);

  // Update file name and preview when user selects a file
  fileInput.addEventListener('change', () => {
    if (fileInput.files.length) {
      fileNameLabel.textContent = fileInput.files[0].name;

      // Show image preview
      const reader = new FileReader();
      reader.onload = (e) => {
        previewImg.src = e.target.result;
        previewContainer.style.display = 'block';
      };
      reader.readAsDataURL(fileInput.files[0]);
    } else {
      fileNameLabel.textContent = 'No file chosen';
      previewImg.src = '';
      previewContainer.style.display = 'none';
    }
  });

  // Function to create & show error messages under inputs
function showError(input, message) {
  clearError(input);
  const error = document.createElement('div');
  error.className = 'error-message';
  error.textContent = message;
  input.insertAdjacentElement('afterend', error);
  input.setAttribute('aria-invalid', 'true');

  // Update screen reader announcer
  const announcer = document.getElementById('error-announcer');
  if (announcer) announcer.textContent = message;
}


  // Remove error message for an input if present
function clearError(input) {
  const next = input.nextElementSibling;
  if (next && next.classList.contains('error-message')) {
    next.remove();
    input.removeAttribute('aria-invalid');
  }
  
  // Clear screen reader announcer if no other errors exist
  const announcer = document.getElementById('error-announcer');
  if (announcer) {
    // Check if there are any other visible error messages on the page
    const anyErrors = document.querySelector('.error-message');
    if (!anyErrors) {
      announcer.textContent = '';
    }
  }
}

  // Validate form fields, return true if valid, else false
  function validateForm() {
    let valid = true;

    // Title validation (required, min 3 chars)
    const title = form.title;
    clearError(title);
    if (!title.value.trim()) {
      showError(title, 'Title is required.');
      valid = false;
    } else if (title.value.trim().length < 3) {
      showError(title, 'Title must be at least 3 characters.');
      valid = false;
    }

    // Content validation (required, min 20 chars)
    const content = form.content;
    clearError(content);
    if (!content.value.trim()) {
      showError(content, 'Content is required.');
      valid = false;
    } else if (content.value.trim().length < 20) {
      showError(content, 'Content must be at least 20 characters.');
      valid = false;
    }

    // Tags validation (required, must start with #, at least one tag)
    const tags = form.tags;
    clearError(tags);
    if (!tags.value.trim()) {
      showError(tags, 'At least one tag is required.');
      valid = false;
    } else if (!/^#\w+/.test(tags.value.trim())) {
      showError(tags, 'Tags must start with a #.');
      valid = false;
    }

    // Image validation (optional - if file chosen, check type & size)
    clearError(fileInput);
    if (fileInput.files.length) {
      const file = fileInput.files[0];
      const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        showError(fileInput, 'Image must be JPG, PNG, GIF, or WEBP.');
        valid = false;
      }
      // Max size 5MB
      else if (file.size > 5 * 1024 * 1024) {
        showError(fileInput, 'Image size must be under 5MB.');
        valid = false;
      }
    }

    return valid;
  }

  // Show loading state on submit button
  function setLoading(isLoading) {
    if (isLoading) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Submitting...`;
    } else {
      submitBtn.disabled = false;
      submitBtn.innerHTML = `<i class="fas fa-paper-plane"></i> Submit Article`;
    }
  }

  // On form submit
  form.addEventListener('submit', (e) => {
    e.preventDefault();

    // Clear all previous errors first
    [...form.elements].forEach(el => clearError(el));

    if (validateForm()) {
      setLoading(true);
      // Submit form normally (can be replaced with AJAX if wanted)
      form.submit();
    } else {
      // Validation failed, focus on first invalid input
      const firstError = form.querySelector('[aria-invalid="true"]');
      if (firstError) firstError.focus();
    }
  });

  // Dark mode toggle on page load
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'dark') {
    document.body.classList.add('dark-mode');
  }
});
