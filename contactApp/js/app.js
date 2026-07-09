document.addEventListener('DOMContentLoaded',function(){
    
    // show record
    var tbody = document.getElementById('tbody');
    function fetchData(){
       fetch('script/fetch-data.php')
       .then((response)=> response.json())
       .then((data)=>{
        var tr = '';
        for(var i in data){
            tr+=`<tr>
                        <td class="id-cell text-nowrap">#00${data[i].id}</td>
                        <td>
                        <div class="sender-wrap">
                            <div class="sender-avatar text-nowrap avatar-gray">${data[i].sender.split(' ').map(word => word[0]).join('').substring(0, 2).toUpperCase()}</div>
                            <span class="sender-name text-nowrap">${data[i].sender}</span>
                        </div>
                        </td>
                        <td>
                        <div class="contact-email text-nowrap">${data[i].email}</div>
                        <div class="contact-phone text-nowrap">${data[i].phone}</div>
                        </td>
                        <td><span class="text-capitalize badge-tag badge-partnership">${data[i].subject}</span></td>
                        <td class="msg-preview text-nowrap">${data[i].message.length > 20 ? `${data[i].message.substr(0,20)}...` : data[i].message.substr(0,20)}</td>
                        <td class="submitted-date text-nowrap">${data[i].date}</td>
                        <td class="actions-cell text-nowrap"><a href="detail-message.php?id=${data[i].id}"><i class="fa-regular text-primary fa-eye me-3"></i></a><i data-id="${data[i].id}" class="fa-regular deleteMessage fa-trash-can text-danger"></i></td>
                    </tr>`;
                }
            tbody.innerHTML = tr;
       }).catch((error)=>{
        alert(error);
       })
    }
    if(tbody){
        fetchData();
    }
    

    var nameErr = document.querySelector('.name');
    var emailErr = document.querySelector('.email');
    var roleErr = document.querySelector('.role');
    var messageErr = document.querySelector('.message');
    const fullName = document.getElementById('fullName');
    if(fullName && nameErr){
        fullName.addEventListener('focus',function(){
            nameErr.style.display = 'none';
        })
    }
    const emailAddress = document.getElementById('emailAddress');
    if(emailAddress && emailErr){
        emailAddress.addEventListener('focus',function(){
            emailErr.style.display = 'none';
        })
    }
    const subjectSelect = document.getElementById('subjectSelect');
    if(subjectSelect && roleErr){
        subjectSelect.addEventListener('focus',function(){
            roleErr.style.display = 'none';
        })
    }
    const messageText = document.getElementById('messageText');
    if(messageText && messageErr){
        messageText.addEventListener('focus',function(){
            messageErr.style.display = 'none';
        })
    }

    // add record
    const submitbtn = document.getElementById('submitbtn');
    if(submitbtn){
        submitbtn.addEventListener('click',function(event){
            event.preventDefault();
            var fullName = document.getElementById('fullName').value;
            var emailAddress = document.getElementById('emailAddress').value;
            var phoneNumber = document.getElementById('phoneNumber').value;
            var subjectSelect = document.getElementById('subjectSelect').value;
            var messageText = document.getElementById('messageText').value;
    
        
            if(!fullName){
                nameErr.style.display = 'block';
                return;
            }
            if(!emailAddress){
                emailErr.style.display = 'block';
                return;
            }
            if(!subjectSelect){
                roleErr.style.display = 'block';
                return;
            }
            if(!messageText){
                messageErr.style.display = 'block';
                return;
            }
    
            const formdata = {
                name:fullName,
                email:emailAddress,
                phone:phoneNumber,
                subject:subjectSelect,
                message:messageText,
            }
    
            const jsondata = JSON.stringify(formdata);
    
            fetch('Admin/script/insert-data.php',{
                method:'POST',
                body:jsondata,
                headers:{
                    'Content-Type':'application/json'
                }
            })
            .then((response)=> response.json())
            .then((data)=>{
                if(data.message === 'success'){
                    alert(data.message);
                    fetchData();
                    document.getElementById('fullName').value = '';
                    document.getElementById('emailAddress').value = '';
                    document.getElementById('phoneNumber').value = '';
                    document.getElementById('subjectSelect').value = '';
                    document.getElementById('messageText').value = '';
                }
    
                if(data.status === 'error'){
                    alert("Can't inserted");
                }
            }).catch((error)=>{
                alert(error);
            })
    
        });
    }

    function fetchSingle(){
        var detailMessage = document.getElementsByClassName('detailMessage')[0];
        const url = new URLSearchParams(window.location.search);
        const id = url.get('id');
        if(!id) return;
        fetch('script/single-message.php?id=' + id)
        .then((response)=> response.json())
        .then((data)=>{
            detailMessage.innerHTML = ` <div class="col-12 col-lg-4">
                            <div class="info-card">
                                <div class="info-icon"><i class="bi bi-person-fill"></i></div>

                                <p class="field-label">Full Name</p>
                                <p class="field-value m-name">${data[0].sender}</p>

                                <p class="field-label">Email Address</p>
                                <p class="field-value m-email contact-line"><i class="bi bi-envelope-fill"></i>${data[0].email}</p>

                                <p class="field-label mb-1">Phone Number</p>
                                <p class="field-value m-phone contact-line mb-0"><i class="bi bi-telephone-fill"></i>${data[0].phone}</p>
                            </div>
                        </div>
                         <div class="col-12 col-lg-8">
                            <div class="message-card">
                                <p class="complete-label">Complete Message</p>
                                <div class="message-body">
                                    <p>${data[0].message}</p>
                                </div>

                                <div class="action-row">
                                <button class="btn btn-back"><i class="bi bi-arrow-left-circle me-1"></i> Back</button>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-archive"><i class="bi bi-box-arrow-in-down me-1"></i> Archive</button>
                                    <button class="btn btn-delete"><i class="bi bi-trash-fill me-1"></i> Delete</button>
                                </div>
                                </div>
                            </div>
                        </div>`;
        })
    }
    fetchSingle();


    // delete message
    if(tbody){
        tbody.addEventListener('click',function(event){
            const btn = event.target.closest('.deleteMessage');
            if(btn){
                const deleteId = btn.getAttribute('data-id');
                fetch('script/delete-message.php?id=' + deleteId)
                .then((response)=> response.json())
                .then((data)=>{
                    if(data.status === 'success'){
                        fetchData();
                        alert(data.message);
                    }else if(data.status === 'error'){
                        alert(data.message);
                    }
                })
            }
        });
    }


    // search message
    const searchInput = document.querySelector('.search-input');
    if(tbody){
        if(searchInput){
            searchInput.addEventListener('input',function(event){
                const search = event.target.value;
                fetch('script/search-data.php?search=' + search)
                .then((response)=> response.json())
                .then((data)=>{
                     var tr = '';
                    for(var i in data){
                        tr+=`<tr>
                                    <td class="id-cell">#00${data[i].id}</td>
                                    <td>
                                    <div class="sender-wrap">
                                        <div class="sender-avatar avatar-gray">AS</div>
                                        <span class="sender-name">${data[i].sender}</span>
                                    </div>
                                    </td>
                                    <td>
                                    <div class="contact-email">${data[i].email}</div>
                                    <div class="contact-phone">${data[i].phone}</div>
                                    </td>
                                    <td><span class="text-capitalize badge-tag badge-partnership">${data[i].subject}</span></td>
                                    <td class="msg-preview">${data[i].message.length > 20 ? `${data[i].message.substr(0,20)}...` : data[i].message.substr(0,20)}</td>
                                    <td class="submitted-date">${data[i].date}</td>
                                    <td class="actions-cell"><a href="detail-message.php?id=${data[i].id}"><i class="fa-regular text-primary fa-eye me-3"></i></a><i data-id="${data[i].id}" class="fa-regular deleteMessage fa-trash-can text-danger"></i></td>
                                </tr>`;
                            }
                        tbody.innerHTML = tr;
                });
            });
        }
    }
        


    // create account
    const toggleEye = document.querySelector('.toggle-eye');
    if(toggleEye){
        var type = true;
        toggleEye.addEventListener('click',()=>{
            const accountPasswordField = document.querySelector('.account-password');
            type = !type;
            accountPasswordField.type = type ? 'text' : 'password';
        });
    }


    const createAccount = document.getElementById('create-account');
    if(createAccount){
        createAccount.addEventListener('click',function(event){
            const accountName = document.querySelector('.account-name').value;
            const accountEmail = document.querySelector('.account-email').value;
            const accountPassword = document.querySelector('.account-password').value;
            event.preventDefault();

            if(!accountName){
                alert('Field is required');
                return;
            }

            if(!accountEmail){
                alert('Fields is required');
                return;
            }

            if(!accountPassword){
                alert('Field is required');
                return;
            }


            const data = {
                name:accountName,
                email:accountEmail,
                password:accountPassword,
            }

            const jsonData = JSON.stringify(data);

            fetch('script/create-account.php',{
                method:'POST',
                body:jsonData,
                headers:{
                    'Content-Type':'application/json'
                }
            })
            .then((response)=> response.json())
            .then((data)=> {
                if(data.status === 'success'){
                    alert(data.message);
                    window.location.href="http://localhost/contactApp/Admin/index.php";
                }else if(data.status === 'error'){
                    alert(data.message);
                }
            })
        
        });
    }


    // fetch user
    var userOutput = document.querySelector('#userOutput');
    function fetchUser(){
        fetch('script/user.php')
       .then((response)=> response.json())//${data[i].sender.split(' ').map(word => word[0]).join('').substring(0, 2).toUpperCase()}
       .then((data)=>{
        var tr = '';
        for(var i in data){
            tr+=`<tr>
                    <td>
                        <div class="member-wrap">
                        <div class='border d-flex justify-content-center align-items-center' style='background-color:#E5E7EB;height:40px;width:40px;border-radius:100%;'>
                            ${data[i].prof_img ? `<img src="../Admin/images/${data[i].prof_img}" alt="Elena Rodriguez">` : `<span class='fw-bold'>${data[i].name.split(' ').map(word => word[0]).join('').substring(0, 2).toUpperCase()}</span>`}
                        </div>
                        <div>
                            <p class="member-name">${data[i].name}</p>
                            <p class="member-email mb-0">${data[i].email}</p>
                        </div>
                        </div>
                    </td>
                    <td><span class="role-badge text-capitalize role-member">${data[i].role}</span></td>
                    <td class="status-suspended text-capitalize text-success "><span class="status-dot bg-success"></span>${data[i].account_status}</td>
                    <td><span class="role-badge text-capitalize role-member">${data[i].date}</span></td>
                    <td class="actions-cell"><a href="edit-user.php?id=${data[i].id}"><i class="fa-regular text-primary fa-pen-to-square me-3"></i></i></a><i class="fa-regular fa-trash-can text-danger deleteuser" data-id="${data[i].id}"></i></td>
                </tr>`;
                }
            userOutput.innerHTML = tr;
       }).catch((error)=>{
        console.log(error);
       });
    }
    if(userOutput){
        fetchUser();
    }


    // login account

    const loginAccount = document.getElementById('loginAccount');
    if(loginAccount){
        loginAccount.addEventListener('click',function(event){
            event.preventDefault();
            const loginEmail = document.querySelector('.loginEmail').value;
            const loginPassword = document.querySelector('#loginPassword').value;
            if(!loginEmail){
                alert('Field is required');
                return;
            }

            if(!loginPassword){
                alert("Field is required");
                return;
            }

            const data = {
                l_email:loginEmail,
                l_password:loginPassword
            }
            const jsonData = JSON.stringify(data);
            fetch('script/login-account.php',{
                method:'POST',
                body:jsonData,
                headers:{
                    'Content-Type':'application/json'
                }
            })
            .then((response)=> response.json())
            .then((data)=>{
                if(data.status === 'error'){
                    alert(data.message);
                }else if(data.status === 'success'){
                    alert(data.message);
                    window.location.href="http://localhost/contactApp/Admin/dashboard.php";
                }
            });
        });
    }

    // delete user 
    if(userOutput){
        userOutput.addEventListener('click',function(event){
            const btn = event.target.closest('.deleteuser');
            if(btn){
                const deleteId = btn.getAttribute('data-id');
                fetch('script/delete-user.php?id=' + deleteId)
                .then((response)=> response.json())
                .then((data)=>{
                    if(data.status === 'success'){
                        alert(data.message);
                        fetchUser();
                    }else{
                        alert('User cannot deleted ');
                    }
                })
            }
        })
    }


    // search user
    const userSearch = document.querySelector('.user-search');
    if(userOutput){
        if(userSearch){
            userSearch.addEventListener('input',function(event){
                const search = event.target.value;
                fetch('script/search-user.php?search=' + search)
                .then((response)=> response.json())
                .then((data)=>{
                     var tr = '';
                    for(var i in data){
                         tr+=`<tr>
                        <td>
                            <div class="member-wrap">
                            <img src="https://i.pravatar.cc/100?img=32" alt="Elena Rodriguez">
                            <div>
                                <p class="member-name">${data[i].name}</p>
                                <p class="member-email mb-0">${data[i].email}</p>
                            </div>
                            </div>
                        </td>
                        <td><span class="role-badge text-capitalize role-member">${data[i].role}</span></td>
                        <td class="status-suspended text-capitalize text-success "><span class="status-dot bg-success"></span>${data[i].account_status}</td>
                        <td><span class="role-badge text-capitalize role-member">${data[i].date}</span></td>
                        <td class="actions-cell"><a href="edit-user.php?id=${data[i].id}"><i class="fa-regular text-primary fa-pen-to-square me-3"></i></i></a><i class="fa-regular fa-trash-can text-danger deleteuser" data-id="${data[i].id}"></i></td>
                    </tr>`;
                    }
                userOutput.innerHTML = tr;
                });
            });
        }
    }

    // fetch signle user
    var editUser = document.getElementsByClassName('editUser')[0];
    function fetchSingleUser(){
        const url = new URLSearchParams(window.location.search);
        const id = url.get('id');
        if(!id) return;
        fetch('script/single-user.php?id=' + id)
        .then((response)=> response.json()) //  ${data[0].prof_img ? `<img src="../Admin/images/${data[0].prof_img}" alt="profile">` : data[0].name.split(' ').map(word => word[0]).join('').substring(0, 2).toUpperCase()}
        .then((data)=>{
            editUser.innerHTML = `<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                            <div>
                                <h1 class="page-title">Edit Member</h1>
                                <p class="page-subtitle">Manage your organization's members and their access permissions.</p>
                            </div>
                        </div>
                        <!-- Profile card -->
                        <form><div class="profile-card">
                            <div class="avatar-wrap">
                            ${data[0].prof_img ? `<img src="../Admin/images/${data[0].prof_img}" alt="profile">` : ` <div style="height:90px;width:90px;background-color:#E1E6FB;" class='border rounded-2 d-flex justify-content-center align-items-center'><i style='color:#2952E3;' class="fa-solid fs-3 fa-user"></i></div>`}
                               
                                <div class="avatar-cam"><i class="bi bi-camera-fill"></i></div>
                            </div>
                            <div>
                            <p class="profile-name">${data[0].name ? data[0].name : 'No Name'}</p>
                            <p class="profile-role">${data[0].email ? data[0].email : 'No Email'}</p>
                            <label for='upload-image' class="btn btn-upload">
                                <span>Upload New Photo<span/>
                                <input type='file' id='upload-image' class='user-profile' hidden/>
                                <input type='text' id='upload-image' class='old-image' value='${data[0].prof_img ? data[0].prof_img : null }' hidden/>
                            </label>
                            </div>
                        </div>
                        <div class="row g-4 mb-4">
                            <!-- Account Details -->
                            <div class="col-12 col-lg-6">
                            <div class="section-card">
                                <div class="section-header">
                                <i class="bi bi-briefcase-fill"></i>
                                <h5>Account Details</h5>
                                </div>

                                <label class="field-label">Full Name</label>
                                <input type="text" class="form-control userName field-input" value="${data[0].name}">
                                <input type='text' class='updateId' value='${data[0].id}' hidden/>
                                <label class="field-label">Email Address</label>
                                <input type="email" class="form-control field-input useremail" value="${data[0].email}">

                                <label class="field-label mb-2">Phone Number</label>
                                <input type="text" class="form-control field-input userphone mb-0" value="${data[0].phone ? data[0].phone : ''}">
                            </div>
                            </div>

                            <!-- Role & Permissions -->
                            <div class="col-12 col-lg-6">
                            <div class="section-card">
                                <div class="section-header">
                                <i class="bi bi-shield-fill-check"></i>
                                <h5>Role &amp; Permissions</h5>
                                </div>

                                <label class="field-label">Role</label>
                                <select class="form-select userrole field-select">
                                    <option ${data[0].role === 'admin' ? 'selected' : ''} value='admin'>Admin</option>
                                    <option ${data[0].role === 'moderator' ? 'selected' : ''} value='moderator'>Moderator</option>
                                    <option ${data[0].role === 'member' ? 'selected' : ''} value='member'>Member</option>
                                    <option ${data[0].role === 'user' ? 'selected' : ''} value='user'>User</option>
                                </select>

                                <label class="field-label mt-4 mb-2">Account Status</label>
                                <div class="status-toggle-box">
                                <span>Active Status</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input userstatus" type="checkbox" value='active' ${data[0].account_status === 'active' ? 'checked' : ''}>
                                </div>
                                </div>
                                <p class="helper-text">Disabling this will revoke all member access immediately.</p>
                                </div>
                                <button style='width:200px !important;' class="btn btn-save">Save Changes</button>
                                </div>
                            </div></form>`;
        })
    }
    fetchSingleUser();


    if(editUser){
        editUser.addEventListener('click',function(event){
            const saveChangeBtn = event.target.closest('.btn-save');
            if(saveChangeBtn){
                event.preventDefault();
                const  updateId = document.querySelector('.updateId').value;
                const  oldImage = document.querySelector('.old-image').value;
                const  userName = document.querySelector('.userName').value;
                const  fileInput = document.querySelector('.user-profile');
                const  userEmail = document.querySelector('.useremail').value;
                const  userPhone = document.querySelector('.userphone').value;
                const  userRole = document.querySelector('.userrole').value;
                const  userStatus = document.querySelector('.userstatus');
                let status;
                if (userStatus) {
                    status = userStatus.checked ? 'active' : 'suspended';
                } else {
                    status = 'unknown'; // fallback if checkbox not found
                }

                const file = fileInput.files[0];

                const formdata = new FormData();
                formdata.append('id',updateId);
                formdata.append('oldImage',oldImage);
                formdata.append('name',userName);
                formdata.append('email',userEmail);
                formdata.append('phone',userPhone);
                formdata.append('role',userRole);
                formdata.append('status',status);

                if(file){
                    formdata.append('profileImg', file);
                }

                fetch('script/edit-user.php',{
                    method:'POST',
                    body:formdata,
                })
                .then((response)=> response.json())
                .then((data)=>{
                    if(data.status === 'success'){
                        alert(data.message);
                        window.location.href = "http://localhost/contactApp/Admin/team.php";
                    }
                })
            }
        })
    }

    const logoutBtn = document.querySelector('.logout');
    if(logoutBtn){
        logoutBtn.addEventListener('click',function(){
            fetch('script/logout.php')
            .then((response)=> response.json())
            .then((data)=> {
                if(data.status === 'success'){
                    alert(data.message);
                    window.location.href='http://localhost/contactApp/Admin/index.php';
                }else if(data.status === 'error'){
                    alert(data.message);
                }
            })
        })
    }

});