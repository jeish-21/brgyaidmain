const applicationForm = document.querySelector('[data-student-application-form]');

if (applicationForm) {
    const barangaySelect = applicationForm.querySelector('#barangay_id');
    const scholarshipSelect = applicationForm.querySelector('#scholarship_id');
    const availabilityMessage = applicationForm.querySelector('#scholarship-availability-message');
    let activeRequest;

    async function loadScholarships(selectedScholarshipId = '') {
        const barangayId = barangaySelect.value;
        activeRequest?.abort();
        scholarshipSelect.disabled = true;
        scholarshipSelect.replaceChildren(new Option('Loading scholarships…', ''));
        availabilityMessage.textContent = '';
        availabilityMessage.classList.remove('text-danger');

        if (!barangayId) {
            scholarshipSelect.replaceChildren(new Option('Select a barangay first', ''));
            availabilityMessage.textContent = 'Choose a barangay to check its active scholarships.';
            return;
        }

        activeRequest = new AbortController();
        const url = new URL(applicationForm.dataset.scholarshipsUrl, window.location.origin);
        url.searchParams.set('barangay_id', barangayId);

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: activeRequest.signal,
            });
            if (!response.ok) {
                throw new Error(`Scholarship lookup failed with status ${response.status}.`);
            }

            const scholarships = await response.json();
            scholarshipSelect.replaceChildren(new Option('Select a scholarship', ''));

            for (const scholarship of scholarships) {
                const option = new Option(
                    `${scholarship.name} (${scholarship.scholarship_type})`,
                    scholarship.id,
                );
                option.selected = String(scholarship.id) === String(selectedScholarshipId);
                scholarshipSelect.add(option);
            }

            if (scholarships.length === 0) {
                availabilityMessage.textContent = 'No active scholarships for this barangay yet. Please ask its Admin to create one and set it to Active.';
                availabilityMessage.classList.add('text-danger');
            } else {
                scholarshipSelect.disabled = false;
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            scholarshipSelect.replaceChildren(new Option('Could not load scholarships', ''));
            availabilityMessage.textContent = 'Could not load scholarships. Please try selecting the barangay again.';
            availabilityMessage.classList.add('text-danger');
        }
    }

    barangaySelect.addEventListener('change', () => loadScholarships());

    if (barangaySelect.value) {
        loadScholarships(scholarshipSelect.dataset.selectedScholarship);
    }
}
