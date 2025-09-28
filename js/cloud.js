const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const fileInput = document.querySelector('.file-input');
  const fileMessage = document.querySelector('.file-message');

  fileInput.addEventListener('change', (event) => {
    const fileList = event.target.files;
    const fileNames = Array.from(fileList).map((file) => file.name);
    fileMessage.textContent = fileNames.join(', ');
  });
  function showMore(id)
  {
    const showmore = document.getElementById('showmore-' + id);
    showmore.classList.toggle('hidden');
  }
  document.addEventListener('click', function(event) {
        const clickedElement = event.target;

        if (
            !clickedElement.closest('.menu-container') &&
            !clickedElement.closest('button')
        ) {
            const menuContainers = document.querySelectorAll('.menu-container');
            menuContainers.forEach(function(container) {
                container.classList.add('hidden');
            });
        }
    });
  function deleteFile(id)
  {
    event.preventDefault();
    const filediv = document.getElementById('file-' + id);

    
    fetch('/delete/ ' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
            filediv.remove();
        } else {
            console.log('error');

        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
  }
  console.log(localStorage.getItem('key'));
  function isKeyValid(id)
  {
    event.preventDefault();

    
    
    
    fetch('/checkkey', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        key: localStorage.getItem('key'),
        file: id,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'Wrong key') {
          const error = document.getElementById('error_' + id);
            error.classList.toggle('opacity-0');
        } else {
          const form = document.getElementById('downloadform-' + id);
  form.action = '/download/' + id;

  const key = localStorage.getItem('key');

  const keyInputElement = document.createElement('input');
  keyInputElement.type = 'hidden';
  keyInputElement.name = 'key';
  keyInputElement.value = key;
  form.appendChild(keyInputElement);

  form.submit();

        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    

    function isKeyValid2(id)
  {
    event.preventDefault();

    const form = document.getElementById('downloadform-' + id);
    form.action = '/download/' + id;
    
    fetch('/checkkey', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        key: document.getElementById('key_manual-' + id).value,
        file: id,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'Wrong key') {
          const error = document.getElementById('error_' + id);
            error.classList.toggle('opacity-0');
        } else {
            
              form.submit();
  

        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }
  

  const storedKey = localStorage.getItem('key');
  const checkboxes = document.getElementsByClassName('file-checkbox');
    for (const checkbox of checkboxes) {
        checkbox.addEventListener('change', function() {
            const atLeastOneChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);

            const deleteButton = document.getElementById('supprimer');
            const downloadButton = document.getElementById('downloads');
            const selectallbutton = document.getElementById('selectall');
            deleteButton.style.display = atLeastOneChecked ? 'block' : 'none';
            downloadButton.style.display = atLeastOneChecked ? 'block' : 'none';
            selectallbutton.style.display = atLeastOneChecked ? 'block' : 'none';
        });
    }

    document.getElementById('supprimer').addEventListener('click', function() {
        const selectedFileIds = [];
        const fileCheckboxes = document.getElementsByClassName('file-checkbox');
        for (const checkbox of fileCheckboxes) {
            if (checkbox.checked) {
                selectedFileIds.push(checkbox.dataset.fileId);
            }
        }


        fetch('/delete-multiple-files', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({
                files: selectedFileIds,
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data.message);
            if (data.message === 'success') {
                for (const fileId of selectedFileIds) {
                    const fileDiv = document.getElementById('file-' + fileId);
                    fileDiv.remove();
                    const deleteButton = document.getElementById('supprimer');
            const downloadButton = document.getElementById('downloads');
            const selectallbutton = document.getElementById('selectall');
            deleteButton.style.display = 'none';
            downloadButton.style.display = 'none';
            selectallbutton.style.display = 'none';
            const checkboxes = document.querySelectorAll('.file-checkbox');
    
    // Check all the checkboxes
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
                }
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
    });

    document.getElementById('downloads').addEventListener('click', function() {
        const selectedFileIds = [];
        const fileCheckboxes = document.getElementsByClassName('file-checkbox');
        for (const checkbox of fileCheckboxes) {
            if (checkbox.checked) {
                selectedFileIds.push(checkbox.dataset.fileId);
            }
        }


        fetch('/download-multiple-files', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({
                files: selectedFileIds,
                key: storedKey,
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data.message);
            if (data.message === 'success') {
                const form = document.getElementById('form-downloads');
                const deleteButton = document.getElementById('supprimer');
            const downloadButton = document.getElementById('downloads');
            const selectallbutton = document.getElementById('selectall');
            deleteButton.style.display = 'none';
            downloadButton.style.display = 'none';
            selectallbutton.style.display = 'none';
            const checkboxes = document.querySelectorAll('.file-checkbox');
    
    // Check all the checkboxes
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });

                form.submit();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
    });
  


  function hashPassword() {
    fetch('/hash', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        key: storedKey,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

  hashPassword();

  function stopSharing(id) {
    event.preventDefault();

    
    fetch('/unshare/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        file: id,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
          const url = document.getElementById('link-' + id);
          const divurl = document.getElementById('url-' + id);
          const copybutton = document.getElementById('copy-' + id);
          divurl.classList.toggle('hidden');
          copybutton.classList.toggle('hidden');
          url.value = '';
        } else {
          console.log(data.message);
        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

  function shareFile(id) {
    event.preventDefault();

    
    fetch('/share/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        key: localStorage.getItem('key'),
        file: id,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
          console.log(data.url);
          const url = document.getElementById('link-' + id);
          const divurl = document.getElementById('url-' + id);
          const copybutton = document.getElementById('copy-' + id);
          divurl.classList.toggle('hidden');
          copybutton.classList.toggle('hidden');
          url.value = data.url;
        } else {
          console.log(data.message);
  

        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    function copyLink(id) {
    event.preventDefault();
    const url = document.getElementById('link-' + id);
    url.select();
    url.setSelectionRange(0, 99999);
    document.execCommand("copy");
}

    function deleteFile(id) {
    event.preventDefault();
    
    fetch('/delete/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify({
        file: id,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
          const divtoremove = document.getElementById('file-' + id);
          divtoremove.remove();
        } 
      })
        .catch((error) => {
            console.error('Error:', error);
        });
  }
  const showFormButton = document.getElementById('showFormButton');
  const hideFormButton = document.getElementById('hideFormButton');
  const formContainer = document.getElementById('formContainer');
  const formito = document.getElementById('formito');

  showFormButton.addEventListener('click', () => {
    formContainer.classList.remove('hidden');
  });

  document.addEventListener('click', (event) => {
  // Vérifier si le clic provient du formulaire ou de son contenu
  if (!formito.contains(event.target) && !showFormButton.contains(event.target)) {
    formContainer.classList.add('hidden');
  }
});
  
              const fillkey = document.getElementById('key');
              const keytofill = localStorage.getItem('key');
              fillkey.value = keytofill;

              const checkboxencrypt = document.getElementById('myCheckbox');
              const inputencrypt = document.getElementById('myInput');
              if (inputencrypt.value == 1) {
                checkboxencrypt.checked = true;
              } else {
                checkboxencrypt.checked = false;
              }
              checkboxencrypt.addEventListener('change', function() {
                if (this.checked) {
                  inputencrypt.value = 1;
                } else {
                  inputencrypt.value = 0;
                }
              });
  function selectAllCheckboxes() {
    const checkboxes = document.querySelectorAll('.file-checkbox');

    if (checkboxes[0].checked) {
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        const deleteButton = document.getElementById('supprimer');
            const downloadButton = document.getElementById('downloads');
            const selectallbutton = document.getElementById('selectall');
            deleteButton.style.display = 'none';
            downloadButton.style.display = 'none';
            selectallbutton.style.display = 'none';
        return;
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
}

const keyInputElement = document.getElementById('key');
keyInputElement.value = localStorage.getItem('key');

  const encryptionKeyElement = document.getElementById('encryptionKey');
  
   const storedRandomString = localStorage.getItem('key');
   const hiddenKeyElement = document.querySelector('#key');




checkKey = () => {
    const key = document.getElementById('key').value;
    localStorage.setItem('key', key);
    window.location.reload();
}

function saveEncryptionKey() {
    const encryptionKeyInput = document.getElementById('encryptionKeyInput');
    const encryptionKey = encryptionKeyInput.value;

    localStorage.setItem('key', encryptionKey);
}
const myCheckbox = document.getElementById('myCheckbox');
  const myInput = document.getElementById('myInput');

  if (myInput.value === '1') {
    myCheckbox.checked = true;
  }

  myCheckbox.addEventListener('change', function() {
    myInput.value = this.checked ? '1' : '0';
  });

  function showMore2(id) {
    const showmore2 = document.getElementById('showmore2-' + id);
    showmore2.classList.toggle('hidden');
  }

  function deletefolder(id) {
    event.preventDefault();
    fetch ('/delete-subfolder/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },     
    })
    .then(response => response.json())
      .then(data => {
        if (data.message === 'success') {
          const folder = document.getElementById('folder-' + id);
          folder.remove();
        }
      })
  }

  function shareSubfolder(id) {
    const shareform = document.getElementById('shareform2-' + id);
    const key_share = localStorage.getItem('key');
    event.preventDefault();
    fetch ('/share-subfolder/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        key: key_share
      })
      
    })
    .then(response => response.json())
      .then(data => {
        if (data.message === 'success') {
          console.log(data.url);
          const url2 = document.getElementById('url2-' + id);
          const link2 = document.getElementById('link2-' + id);
          const copy2 = document.getElementById('copy2-' + id);
          url2.classList.remove('hidden');
          link2.value = data.url;
          copy2.classList.remove('hidden');
        }
      })
  }

  function copyLink2(id) {
    const link2 = document.getElementById('link2-' + id);
    link2.select();
    link2.setSelectionRange(0, 99999);
    document.execCommand('copy');
  }

  function stopShareSubfolder(id) {
    event.preventDefault();
    fetch ('/stop-sharing-subfolder/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
      .then(data => {
        if (data.message === 'success') {
          const url2 = document.getElementById('url2-' + id);
          const link2 = document.getElementById('link2-' + id);
          const copy2 = document.getElementById('copy2-' + id);
          url2.classList.add('hidden');
          link2.value = '';
          copy2.classList.add('hidden');
        }
      })
  }