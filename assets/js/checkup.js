document.addEventListener('DOMContentLoaded', function() {
    const checkupDate = document.getElementById('checkupDate');
    const patientSelect = document.getElementById('patientSelect');
    const saveCheckupBtn = document.getElementById('saveCheckupBtn');
    const printBtn = document.getElementById('printBtn');
    let lastPrescriptionId = null;

    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification-banner ${type}`;
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => { notification.classList.add('show'); }, 10);
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => { document.body.removeChild(notification); }, 500);
        }, 3000);
    }

    function loadInitialData() {
        loadPatientsForDate(checkupDate.value);
        fetch('api/checkup_api.php?action=getDropdownData')
            .then(response => response.json())
            .then(data => {
                populateSelect('diseaseSelect', data.diseases, 'id', 'disease_name', 'Select Disease');
                populateSelect('symptomSelect', data.symptoms, 'id', 'symptom_name', 'Select Symptom');
                populateSelect('testSelect', data.tests, 'id', 'test_name', 'Select Test');
                const internalMeds = data.medicines.filter(m => m.type === 'Internal');
                const externalMeds = data.medicines.filter(m => m.type === 'External');
                populateSelect('medicineInternalSelect', internalMeds, 'id', 'medicine_name', 'Select Internal Medicine');
                populateSelect('medicineExternalSelect', externalMeds, 'id', 'medicine_name', 'Select External Medicine');
            })
            .catch(error => console.error('Error loading dropdown data:', error));
    }
    
    function loadPatientsForDate(date) {
        fetch(`api/checkup_api.php?action=getPatients&date=${date}`)
            .then(res => res.json())
            .then(data => {
                populateSelect('patientSelect', data, 'id', 'name', 'Select Patient');
                clearPatientInfo();
            })
            .catch(error => console.error('Error loading patients:', error));
    }
    
    checkupDate.addEventListener('change', () => loadPatientsForDate(checkupDate.value));
    
    patientSelect.addEventListener('change', function() {
        const patientId = this.value;
        document.getElementById('selectedPatientId').value = patientId;
        if (patientId) {
            fetch(`api/checkup_api.php?action=getPatientDetails&id=${patientId}`)
                .then(res => res.json())
                .then(data => {
                    const infoLastApptElement = document.getElementById('infoLastAppt');
                    if (infoLastApptElement) {
                        infoLastApptElement.value = data.appointment_date ? new Date(data.appointment_date).toLocaleDateString() : 'N/A';
                    }
                });
        } else {
            clearPatientInfo();
        }
    });

    document.querySelectorAll('.add-item-btn').forEach(button => {
        button.addEventListener('click', function() {
            const sourceSelectId = this.dataset.source;
            const targetListId = this.dataset.target;
            const selectElement = document.getElementById(sourceSelectId);
            const selectedText = selectElement.options[selectElement.selectedIndex].text;
            if (selectElement.value && selectedText && !selectedText.startsWith('Select ')) {
                addItemToList(targetListId, selectedText.trim());
                selectElement.selectedIndex = 0;
            }
        });
    });

    function addItemToList(listId, text) {
        const list = document.getElementById(listId);
        if (Array.from(list.children).some(li => li.textContent.replace('×', '').trim() === text)) return;
        const li = document.createElement('li');
        li.textContent = text;
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'remove-item-btn';
        removeBtn.innerHTML = '&times;';
        removeBtn.onclick = () => li.remove();
        li.appendChild(removeBtn);
        list.appendChild(li);
    }
    
    saveCheckupBtn.addEventListener('click', function() {
        const form = document.getElementById('checkupForm');
        const formData = new FormData(form);
        formData.append('diseases', getListValues('diseaseList'));
        formData.append('symptoms', getListValues('symptomList'));
        formData.append('prescriptions_internal', getListValues('prescriptionInternalList'));
        formData.append('prescriptions_external', getListValues('prescriptionExternalList'));
        formData.append('tests', getListValues('testList'));
        formData.append('action', 'saveCheckup');
        fetch('api/checkup_api.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    lastPrescriptionId = data.prescription_id;
                    printBtn.disabled = false;
                    loadPatientsForDate(checkupDate.value);
                }
            });
    });

    printBtn.addEventListener('click', function() {
        if (lastPrescriptionId) {
            window.open(`print_prescription.php?id=${lastPrescriptionId}`, '_blank');
        } else {
            showNotification('Please save the check-up details before printing.', 'error');
        }
    });
    
    function populateSelect(selectId, data, valueKey, textKey, defaultOptionText) {
        const select = document.getElementById(selectId);
        select.innerHTML = '';
        if (defaultOptionText) {
            select.add(new Option(defaultOptionText, ''));
        }
        data.forEach(item => {
            select.add(new Option(item[textKey], item[valueKey]));
        });
    }
    
    function clearPatientInfo() {
        document.getElementById('selectedPatientId').value = '';
        const infoLastApptElement = document.getElementById('infoLastAppt');
        if (infoLastApptElement) {
            infoLastApptElement.value = '';
        }
        printBtn.disabled = true;
        lastPrescriptionId = null;
        clearFormLists();
    }

    function getListValues(listId) {
        const list = document.getElementById(listId);
        return Array.from(list.children).map(li => li.textContent.replace('×', '').trim()).join('; ');
    }
    
    function clearFormLists() {
        document.querySelectorAll('.item-list').forEach(list => list.innerHTML = '');
        document.getElementById('checkupForm').reset();
    }

    loadInitialData();
});