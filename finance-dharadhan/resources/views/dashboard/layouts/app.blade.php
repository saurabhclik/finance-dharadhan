<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Skydash Admin</title>
    <!-- plugins:css -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style1.css') }}">

    <!-- endinject -->

    <link rel="shortcut icon" href="assets/images/favicon.png" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet"/>

  </head>
  <body>
   
<script>
function addEmiButtonField() {
    const wrapper = document.getElementById('button-wrapper');

    const div = document.createElement('div');
    div.classList.add('input-group', 'mb-2');

    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'buttons[]'; // keeps the same field name
    input.className = 'form-control form-control-sm';
    input.placeholder = 'Button Text';

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-danger btn-sm';
    removeBtn.innerText = '➖';
    removeBtn.onclick = () => div.remove();

    div.appendChild(input);
    div.appendChild(removeBtn);

    wrapper.appendChild(div);
}
</script>

    <script>
function deleteMenuField(button) {
    // Find the parent row and remove it
    const row = button.closest('.menu-item-row');
    if(row) {
        row.remove();
    }
}
</script>

    <script>
function addMenuField(wrapperId, key) {
    const wrapper = document.getElementById(wrapperId);
    const row = document.createElement('div');
    row.classList.add('row', 'mb-2', 'align-items-center');

    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="${key}[title][]" class="form-control" placeholder="Title">
        </div>
        <div class="col-md-5">
            <input type="text" name="${key}[url][]" class="form-control" placeholder="URL">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-sm btn-primary w-100" onclick="addMenuField('${wrapperId}','${key}')">+</button>
        </div>
    `;
    wrapper.appendChild(row);
}
</script>
   <script>
function addMenuField(wrapperId, name) {
    let wrapper = document.getElementById(wrapperId);

    let div = document.createElement('div');
    div.classList.add('row','mb-2','align-items-center');

    div.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="${name}[title][]" class="form-control" placeholder="Title">
        </div>

        <div class="col-md-5">
            <input type="text" name="${name}[url][]" class="form-control" placeholder="URL">
        </div>

        <div class="col-md-2">
            <button type="button" class="btn  btn-sm "style=background-color:#4B49AC;color:white;width:40px; onclick="this.parentElement.parentElement.remove()">-</button>
        </div>
    `;

    wrapper.appendChild(div);
}
</script>
 
    <script>
        let index = {{ !empty($why['features']) ? count($why['features']) : 1 }};

function addFeature() {
    let wrapper = document.getElementById('feature-wrapper');

    let html = `
        <div class="col-md-4">
            <div class="border p-2 mb-2 rounded">

                <input type="text" name="features[${index}][title]" 
                    class="form-control form-control-sm mb-1" placeholder="Title">

                <input type="text" name="features[${index}][icon]" 
                    class="form-control form-control-sm mb-1" placeholder="Icon">

                <textarea name="features[${index}][desc]" 
                    class="form-control form-control-sm" rows="2"
                    placeholder="Description"></textarea>

                <button type="button" class="btn  btn-sm mt-2 remove-feature">
                    Delete
                </button>

            </div>
        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    index++;
}

// DELETE FEATURE
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-feature')) {
        e.target.closest('.col-md-4').remove();
    }
});

        </script>
<script>
function addButtons() {
    let wrapper = document.getElementById('button-wrapper');

    let div = document.createElement('div');
    div.className = 'mb-2';

    div.innerHTML = `
        <input type="text" name="btn_text[]" class="form-control mb-1" placeholder="Button Text">
        <input type="text" name="btn_link[]" class="form-control" placeholder="Button Link">
    `;

    let button = wrapper.querySelector('button');
    wrapper.insertBefore(div, button);
}
</script>

    <script>
function addMenu() {
    let wrapper = document.querySelector('.mb-3'); // parent div

    let input = document.createElement('input');
    input.type = 'text';
    input.name = 'menu[]';
    input.className = 'form-control mb-2';
    input.placeholder = 'Menu item';

    wrapper.insertBefore(input, wrapper.querySelector('button'));
}
</script>


<script>
let stepIndex = {{ !empty($process['steps']) ? count($process['steps']) : 0 }};

function addStep() {
    let html = `
    <div class="card mb-2 p-2 step-item">
        <div class="d-flex gap-2 align-items-center">
            <span class="fw-bold">${stepIndex + 1}.</span>
            <input type="text" name="steps[${stepIndex}][title]" class="form-control form-control-sm" placeholder="Step Title">
            <input type="text" name="steps[${stepIndex}][icon]" class="form-control form-control-sm" placeholder="Bootstrap Icon Class (optional)">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeStep(this)">✖</button>
        </div>
        <textarea name="steps[${stepIndex}][description]" class="form-control form-control-sm mt-1" placeholder="Step Description"></textarea>
    </div>
    `;
    document.getElementById('steps-wrapper').insertAdjacentHTML('beforeend', html);
    stepIndex++;
}

function removeStep(button) {
    button.closest('.step-item').remove();

    // Optional: Re-index the step numbers and input names
    const steps = document.querySelectorAll('#steps-wrapper .step-item');
    steps.forEach((step, idx) => {
        step.querySelector('.fw-bold').textContent = (idx + 1) + '.';
        step.querySelector('input[name^="steps"][name$="[title]"]').setAttribute('name', `steps[${idx}][title]`);
        step.querySelector('input[name^="steps"][name$="[icon]"]').setAttribute('name', `steps[${idx}][icon]`);
        step.querySelector('textarea[name^="steps"][name$="[description]"]').setAttribute('name', `steps[${idx}][description]`);
    });

    stepIndex = steps.length;
}
</script>
<script>
let index = document.querySelectorAll('#feature-wrapper .col-md-4').length;

function addFeature() {
    let html = `
    <div class="col-md-4">
        <div class="border p-2 mb-2 rounded">
            <input type="text" name="features[${index}][title]" class="form-control form-control-sm mb-1" placeholder="Title">
            <input type="text" name="features[${index}][icon]" class="form-control form-control-sm mb-1" placeholder="Icon">
            <textarea name="features[${index}][desc]" class="form-control form-control-sm" rows="2" placeholder="Description"></textarea>
        </div>
    </div>`;

    document.getElementById('feature-wrapper').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>


<script>
    let memberIndex = 1;

    function addMember() {
        let wrapper = document.getElementById('members-wrapper');

        let html = `
            <div class="member-item mb-3 border p-3">
                <input type="text" name="members[${memberIndex}][name]" placeholder="Name" class="form-control mb-2">

                <input type="text" name="members[${memberIndex}][role]" placeholder="Role" class="form-control mb-2">
                 <input type="color"name="members[${memberIndex}][bg_color]"placeholder="bg-color"class="form-control mb-2">

                <input type="file" name="members[${memberIndex}][image]" class="form-control mb-2">

                <button type="button" onclick="removeMember(this)" class="btn btn-danger btn-sm">Remove</button>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
        memberIndex++;
    }

    function removeMember(button) {
        button.closest('.member-item').remove();
    }
</script>


    <script>
let statIndex = {{ count($finance['stats'] ?? []) }};

function addStat() {
    let html = `
    <div class="d-flex mb-2 gap-2 align-items-center stat-item">
        <input type="text" name="stats[${statIndex}][number]" class="form-control form-control-sm" placeholder="Number">
        <input type="text" name="stats[${statIndex}][text]" class="form-control form-control-sm" placeholder="Text">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeStat(this)">✖</button>
    </div>`;

    document.getElementById('stats-wrapper').insertAdjacentHTML('beforeend', html);
    statIndex++;
}

function removeStat(btn) {
    btn.closest('.stat-item').remove();
}
</script>
{{-- <script>
    let index = document.querySelectorAll('#team-wrapper > div').length;

function addTeamMember() {
    let html = `
    <div class="d-flex mb-2">
        <input type="text" name="team_members[${index}][name]" class="form-control me-2" placeholder="Name">
        <input type="text" name="team_members[${index}][role]" class="form-control me-2" placeholder="Role">
        <input type="color" name="team_members[${index}][bg_color]" value="#ffffff" class="form-control me-2" style="width:60px;">
        <input type="file" name="team_members[${index}][image]" class="form-control me-2">
    </div>`;
    document.getElementById('team-wrapper').insertAdjacentHTML('beforeend', html);
    index++;
}

    </script> --}}
    <script>
        //  let addMemberIndex = 0; 
function addMember() {
    let wrapper = document.getElementById('members-wrapper');

    // Count current members to get unique index
    let index = wrapper.querySelectorAll('.member-item').length;

    let html = `
    <div class="member-item row mb-3 align-items-center">

        <div class="col-md-3">
            <input type="text" name="members[${index}][name]" class="form-control" placeholder="Name">
        </div>

        <div class="col-md-3">
            <input type="text" name="members[${index}][role]" class="form-control" placeholder="Role">
        </div>

        <div class="col-md-2">
            <input type="color" name="members[${index}][bg_color]" class="form-control" value="#ffffff">
        </div>

        <div class="col-md-3">
            <input type="file" name="members[${index}][image]" class="form-control">
        </div>

        <div class="col-md-1">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeMember(this)">✖</button>
        </div>

    </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
}

function removeMember(button) {
    button.closest('.member-item').remove();
}

</script>


    <script>
function removeField(btn){
    btn.parentElement.remove();
}

function addTeamMember(){
    let wrapper = document.getElementById('team-wrapper');
    let html = `
    <div class="d-flex mb-3 align-items-center">
        <input type="text" name="name[]" class="form-control form-control-sm me-2" placeholder="Name">
        <input type="text" name="role[]" class="form-control form-control-sm me-2" placeholder="Role">
        <input type="color" name="bg_color[]" class="form-control form-control-sm me-2" value="#FFFFFF">
        <input type="file" name="image[]" class="form-control form-control-sm me-2">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeField(this)">✖</button>
    </div>`;
    wrapper.insertAdjacentHTML('beforeend', html);
}
</script>

<script>
// Attach SweetAlert to the button
document.getElementById('saveBtn').addEventListener('click', function() {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success"
            });
        }
    });
});
</script>




<script>
    let featureIndex = 0; 
function addFeature() {
    let html = `
    <div class="border p-2 mb-2 rounded">
        <input type="text" name="features[${featureIndex}][title]" class="form-control form-control-sm mb-1" placeholder="Title">
        <input type="text" name="features[${featureIndex}][icon]" class="form-control form-control-sm mb-1" placeholder="Icon class">
        <textarea name="features[${featureIndex}][desc]" class="form-control form-control-sm" rows="2" placeholder="Description"></textarea>
    </div>
    `;
    document.getElementById('feature-wrapper').insertAdjacentHTML('beforeend', html);
    featureIndex++;
}
</script>

    <script>
function addField(type) {
    let container = document.querySelector('form');
    let input = document.createElement('input');

    input.type = 'text';
    input.name = type + '[]';
    input.className = 'form-control mb-1';
    input.placeholder = 'Add new';

    container.insertBefore(input, container.querySelector('button[type="submit"]'));
}
</script>
    <script>let cropper;

document.getElementById('upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const reader = new FileReader();

    reader.onload = function(event) {
        const image = document.getElementById('image');
        image.src = event.target.result;

        if (cropper) {
            cropper.destroy();
        }

        cropper = new Cropper(image, {
            aspectRatio: 1,
            viewMode: 1
        });
    };

    reader.readAsDataURL(file);
});

function cropImage() {
    if (!cropper) {
        alert("Please select an image first!");
        return;
    }

    const canvas = cropper.getCroppedCanvas({
        width: 200,
        height: 200
    });

    document.getElementById('cropped').src = canvas.toDataURL();
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Select the submit button
    const submitBtn = document.querySelector('.hover-btn');

    submitBtn.addEventListener('click', function (e) {
        e.preventDefault(); // Prevent the form from submitting immediately

        Swal.fire({
            title: "Drag me!",
            text: "You can drag this popup around",
            icon: "success",
            draggable: true,
            showConfirmButton: true,
            confirmButtonText: 'OK',
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form after confirmation
                const form = submitBtn.closest('form'); // Find the nearest form
                if (form) form.submit();
            }
        });
    });
});
</script>
    <script>
      const fileInput = document.getElementById('incomeProof');
        const fileLabel = document.getElementById('fileLabel');
        const fileName = document.getElementById('fileName');
        const form = document.getElementById('loanForm');
        const successMessage = document.getElementById('successMessage');

        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                fileName.textContent = e.target.files[0].name;
                fileLabel.classList.add('has-file');
            } else {
                fileName.textContent = 'Choose file or drag here';
                fileLabel.classList.remove('has-file');
            }
        });

        // Add focus animations
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('invalid', function() {
                this.classList.add('input-error');
                setTimeout(() => this.classList.remove('input-error'), 300);
            });
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (form.checkValidity()) {
                // Hide form and show success message
                form.style.display = 'none';
                successMessage.style.display = 'block';
                
                // Scroll to top
                document.getElementById('formCard').scrollIntoView({ behavior: 'smooth' });
            }
        });

        // Drag and drop functionality
        fileLabel.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#3b82f6';
            this.style.background = 'rgba(59, 130, 246, 0.03)';
        });

        fileLabel.addEventListener('dragleave', function() {
            this.style.borderColor = '#d4d4d4';
            this.style.background = '#fafafa';
        });

        fileLabel.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#d4d4d4';
            this.style.background = '#fafafa';
            
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                fileName.textContent = e.dataTransfer.files[0].name;
                fileLabel.classList.add('has-file');
            }
        });
      </script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{ asset('assets/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/template.js') }}"></script>
<script src="{{ asset('assets/js/setting.js') }}"></script>


    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

    <script>
      $(document).ready(function () {
        $('#example').DataTable({
          select: true
        });
      });
    </script>
  <script>
$(document).ready(function(){
$('.preloader').hide();

});
$(document).ready(function() {
    $('#loanTable').DataTable();
});
</script>

<script>$(document).ready(function() {
    $('.add-btn').on('click', function(e) {
        e.preventDefault(); // prevent default link navigation

        // Get the data attribute
        let userLevel = $(this).data('user-level');
        console.log("User Level:", userLevel);

        // Optional: navigate to link after some logic
        window.location.href = $(this).attr('href');
    });
});
</script>
<script>

$("#addUserLevel").click(function(){

    var level = $("#userLevelName").val();

    $.ajax({
        url: "/add-user-level",
        type: "POST",
        data: {
            level_name: level,
            _token: "{{ csrf_token() }}"
        },

        success:function(response){

            alert("User Level Added Successfully");

            $("#userLevelName").val("");

        }

    });

});


</script>
<script>
$(document).ready(function() {
    $('.preloader').hide();
    $('#loanTable').DataTable();
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    // Select all delete buttons
    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = btn.closest('form'); // get the parent form

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // submit the form if confirmed
                }
            });
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const submitBtn = document.querySelector('.submit-btn');

    submitBtn.addEventListener('click', function () {
        Swal.fire({
            title: "Drag me!",
            text: "You can drag this popup around",
            icon: "success",
            draggable: true,
            showConfirmButton: true,
            confirmButtonText: 'OK',
        }).then((result) => {
            if (result.isConfirmed) {
                // Optional: submit the form if needed
                // document.querySelector('#yourFormId').submit();
            }
        });
    });
});
</script>

<script>
// Wait until the DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    const saveBtn = document.getElementById('saveBtn');

    saveBtn.addEventListener('click', function () {
        Swal.fire({
            toast: true,               
            position: "center",
            icon: "success",
            title: "Your work has been saved",
            showConfirmButton: false,
            timer: 6000,
            background: "rgb(75, 73, 172)", 
            color: "#ffffff"
        });
    });
});
</script>

</body>
</html>
