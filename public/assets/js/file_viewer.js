
let currentScale = 1;
let currentRotation = 0;
let dragStartX = 0;
let dragStartY = 0;
let currentX = 0;
let currentY = 0;
let isDragging = false;

// Function to open the modal and display the correct viewer
function openFileViewer(fileUrl) {
    const modal = generateModal();  // Create the modal dynamically
    $('body').append(modal);
    const viewerContainer = $('#viewerContainer');
    // Reset viewer state
    viewerContainer.empty();
    currentScale = 1;
    currentRotation = 0;
    const fileExtension = getFileExtension(fileUrl);

    // Checking file extension to determine the viewer type
    if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
        // Image viewer
        const img = $('<img>').attr('src', fileUrl);
        setupDrag(img);
        viewerContainer.append(img);
    } else if (fileExtension === 'pdf') {
        // PDF viewer (iframe)
        const iframe = $('<iframe>').attr('src', fileUrl).css({ width: '100%', height: '100%' });
        viewerContainer.append(iframe);
    } else if (['doc', 'docx', 'xls', 'xlsx'].includes(fileExtension)) {
        // Google Docs Viewer for Word/Excel files
        const iframe = $('<iframe>').attr('src', `https://docs.google.com/gview?url=${fileUrl}&embedded=true`).css({ width: '100%', height: '100%' });
        viewerContainer.append(iframe);
    } else {
        viewerContainer.html('<p>Cannot preview this file type.</p>');
    }

    // Append modal to the body and show it

    modal.modal('show');  // Show the modal using Bootstrap's modal method
}

// Function to close the modal
function closeModal() {
    $('#fileViewerModal').modal('hide');
    $('#fileViewerModal').remove();  // Remove the modal from the DOM after closing
}

// Zoom and Rotate functions
function zoomIn() {
    currentScale += 0.1;
    applyTransform();
}

function zoomOut() {
    currentScale = Math.max(currentScale - 0.1, 0.1);
    applyTransform();
}

function rotateLeft() {
    currentRotation -= 90;
    applyTransform();
}

function rotateRight() {
    currentRotation += 90;
    applyTransform();
}

// Apply transformation for scaling and rotation
function applyTransform() {
    const content = $('#viewerContainer img');
    if (content.length) {
        content.css('transform', `scale(${currentScale}) rotate(${currentRotation}deg)`);
    }
}

// Setup drag functionality for images
function setupDrag(element) {
    element.on('mousedown', function (e) {
        isDragging = true;
        dragStartX = e.clientX - currentX;
        dragStartY = e.clientY - currentY;
        element.css('cursor', 'grabbing');
    });

    $(document).on('mousemove', function (e) {
        if (isDragging) {
            currentX = e.clientX - dragStartX;
            currentY = e.clientY - dragStartY;

            element.css({
                position: 'absolute',
                left: currentX,
                top: currentY
            });
        }
    });

    $(document).on('mouseup', function () {
        isDragging = false;
        element.css('cursor', 'grab');
    });
}

// Function to extract the file extension from the URL
function getFileExtension(url) {
    const parts = url.split('.');
    return parts[parts.length - 1].toLowerCase();
}

// Function to generate the modal dynamically
function generateModal() {
    const modalHtml = `
      <div class="modal fade" id="fileViewerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">File Viewer</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
              <div class="viewer-container" id="viewerContainer"></div>
              <div class="controls text-center mt-3">
                <button class="btn btn-secondary" onclick="zoomIn()">Zoom In</button>
                <button class="btn btn-secondary" onclick="zoomOut()">Zoom Out</button>
                <button class="btn btn-secondary" onclick="rotateLeft()">Rotate Left</button>
                <button class="btn btn-secondary" onclick="rotateRight()">Rotate Right</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
    return $(modalHtml);  // Return the modal as a jQuery object
}