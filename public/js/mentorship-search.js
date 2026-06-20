(function () {
    'use strict';

    var searchInput = document.getElementById('mentorSearch');
    var resultsEl = document.getElementById('mentorSearchResults');
    var alumniIdInput = document.getElementById('alumni_id');
    var selectedCard = document.getElementById('selectedMentorCard');
    var selectedAvatarEl = document.getElementById('selectedMentorAvatar');
    var selectedNameEl = document.getElementById('selectedMentorName');
    var selectedMetaEl = document.getElementById('selectedMentorMeta');
    var selectedViewBtn = document.getElementById('selectedMentorViewBtn');
    var selectedChangeBtn = document.getElementById('selectedMentorChangeBtn');
    var formEl = document.getElementById('mentorshipRequestForm');
    var modalEl = document.getElementById('mentorProfileModal');
    var modal = modalEl && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
    var modalName = document.getElementById('mentorModalName');
    var modalMeta = document.getElementById('mentorModalMeta');
    var modalBio = document.getElementById('mentorModalBio');
    var modalAvatar = document.getElementById('mentorModalAvatar');
    var modalSelectBtn = document.getElementById('mentorModalSelectBtn');
    var searchUrl = window.AMS_MENTORSHIP_SEARCH_URL;
    var debounceTimer = null;
    var activeMentor = null;
    var modalMentor = null;
    var mentorsById = new Map();
    var minQueryLength = 2;

    if (!searchInput || !resultsEl || !searchUrl) {
        return;
    }

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function mentorMeta(mentor) {
        return [mentor.job_title, mentor.company, mentor.department, mentor.industry]
            .filter(Boolean)
            .join(' · ');
    }

    function renderAvatar(mentor, className) {
        if (mentor.avatar_url) {
            return '<img src="' + escapeHtml(mentor.avatar_url) + '" alt="" class="' + className + '" width="40" height="40">';
        }

        return '<span class="' + className + ' mentor-avatar-initials">' + escapeHtml(mentor.initials) + '</span>';
    }

    function openResults() {
        resultsEl.hidden = false;
        resultsEl.classList.add('is-open');
    }

    function closeResults() {
        resultsEl.hidden = true;
        resultsEl.classList.remove('is-open');
        resultsEl.innerHTML = '';
    }

    function showToast(message) {
        if (!window.bootstrap) {
            return;
        }

        var container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            container.style.zIndex = '1090';
            document.body.appendChild(container);
        }

        var toastEl = document.createElement('div');
        toastEl.className = 'toast align-items-center text-bg-success border-0';
        toastEl.setAttribute('role', 'alert');
        toastEl.innerHTML =
            '<div class="d-flex">' +
            '<div class="toast-body">' + escapeHtml(message) + '</div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
            '</div>';
        container.appendChild(toastEl);
        var toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2500 });
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.remove();
        });
    }

    function updateSelectedCard(mentor) {
        selectedAvatarEl.innerHTML = renderAvatar(mentor, 'mentor-selected-card__avatar-img');
        selectedNameEl.textContent = mentor.name;
        selectedMetaEl.textContent = mentorMeta(mentor) || 'HTU alumni mentor';
        selectedCard.classList.remove('d-none');
    }

    function clearSelection() {
        activeMentor = null;
        alumniIdInput.value = '';
        selectedCard.classList.add('d-none');
        selectedAvatarEl.innerHTML = '';
        selectedNameEl.textContent = '';
        selectedMetaEl.textContent = '';
        var alumniError = document.getElementById('alumniIdError');
        if (alumniError) {
            alumniError.remove();
        }
    }

    function selectMentor(mentor, options) {
        options = options || {};
        activeMentor = mentor;
        mentorsById.set(String(mentor.id), mentor);
        alumniIdInput.value = mentor.id;
        updateSelectedCard(mentor);
        closeResults();
        searchInput.value = '';

        if (options.scroll !== false) {
            selectedCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        if (options.toast !== false) {
            showToast('Selected ' + mentor.name + ' as your mentor.');
        }
    }

    function openProfileModal(mentor) {
        modalMentor = mentor;
        modalName.textContent = mentor.name;
        modalMeta.textContent = mentorMeta(mentor) || 'HTU alumni mentor';
        modalBio.textContent = mentor.bio || 'This alumni has not added a bio yet.';
        modalAvatar.innerHTML = renderAvatar(mentor, 'mentor-modal-avatar__img');
        modal && modal.show();
    }

    function renderResults(mentors, state) {
        if (state === 'loading') {
            resultsEl.innerHTML = '<div class="mentor-search-state mentor-search-state--loading">Searching mentors…</div>';
            openResults();
            return;
        }

        if (!mentors.length) {
            resultsEl.innerHTML = '<div class="mentor-search-state">No mentors found. Try another search.</div>';
            openResults();
            return;
        }

        resultsEl.innerHTML = mentors.map(function (mentor) {
            mentorsById.set(String(mentor.id), mentor);

            return '<div class="mentor-search-result" data-mentor-id="' + mentor.id + '" role="button" tabindex="0">' +
                renderAvatar(mentor, 'mentor-search-result__avatar') +
                '<span class="mentor-search-result__body">' +
                '<span class="mentor-search-result__name">' + escapeHtml(mentor.name) + '</span>' +
                '<span class="mentor-search-result__meta">' + escapeHtml(mentorMeta(mentor) || 'Alumni mentor') + '</span>' +
                '</span>' +
                '<span class="mentor-search-result__actions">' +
                '<button type="button" class="btn btn-sm btn-link mentor-search-result__profile" data-action="profile">View</button>' +
                '<button type="button" class="btn btn-sm btn-primary mentor-search-result__select" data-action="select">Select</button>' +
                '</span>' +
                '</div>';
        }).join('');

        openResults();
    }

    function fetchMentors(query) {
        renderResults([], 'loading');

        var url = new URL(searchUrl, window.location.origin);
        url.searchParams.set('q', query);

        fetch(url.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Search failed');
                }
                return response.json();
            })
            .then(function (payload) {
                renderResults(payload.data || []);
            })
            .catch(function () {
                resultsEl.innerHTML = '<div class="mentor-search-state mentor-search-state--error">Unable to load mentors right now.</div>';
                openResults();
            });
    }

    function handleSearchInput() {
        clearTimeout(debounceTimer);
        var query = searchInput.value.trim();

        if (query.length < minQueryLength) {
            closeResults();
            return;
        }

        debounceTimer = setTimeout(function () {
            fetchMentors(query);
        }, 250);
    }

    searchInput.addEventListener('input', handleSearchInput);

    searchInput.addEventListener('focus', function () {
        var query = searchInput.value.trim();
        if (query.length >= minQueryLength) {
            handleSearchInput();
        }
    });

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeResults();
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.mentor-search-wrapper')) {
            closeResults();
        }
    });

    resultsEl.addEventListener('click', function (event) {
        var row = event.target.closest('[data-mentor-id]');
        if (!row) {
            return;
        }

        var mentor = mentorsById.get(String(row.getAttribute('data-mentor-id')));
        if (!mentor) {
            return;
        }

        var actionBtn = event.target.closest('[data-action]');
        if (actionBtn) {
            event.stopPropagation();
            if (actionBtn.getAttribute('data-action') === 'profile') {
                openProfileModal(mentor);
                return;
            }
            if (actionBtn.getAttribute('data-action') === 'select') {
                selectMentor(mentor);
                return;
            }
        }

        selectMentor(mentor);
    });

    resultsEl.addEventListener('keydown', function (event) {
        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }

        var row = event.target.closest('[data-mentor-id]');
        if (!row || event.target.closest('[data-action="profile"]')) {
            return;
        }

        event.preventDefault();
        var mentor = mentorsById.get(String(row.getAttribute('data-mentor-id')));
        if (mentor) {
            selectMentor(mentor);
        }
    });

    if (modalSelectBtn) {
        modalSelectBtn.addEventListener('click', function () {
            if (modalMentor) {
                selectMentor(modalMentor);
                modal && modal.hide();
            }
        });
    }

    if (selectedViewBtn) {
        selectedViewBtn.addEventListener('click', function () {
            if (activeMentor) {
                openProfileModal(activeMentor);
            }
        });
    }

    if (selectedChangeBtn) {
        selectedChangeBtn.addEventListener('click', function () {
            clearSelection();
            searchInput.focus();
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', function (event) {
            if (!alumniIdInput.value) {
                event.preventDefault();
                var existing = document.getElementById('alumniIdClientError');
                if (existing) {
                    existing.remove();
                }
                var errorEl = document.createElement('div');
                errorEl.id = 'alumniIdClientError';
                errorEl.className = 'text-danger small mb-3';
                errorEl.textContent = 'Please select a mentor before submitting.';
                selectedCard.parentNode.insertBefore(errorEl, selectedCard.nextSibling);
                searchInput.focus();
                searchInput.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    }

    if (window.AMS_SELECTED_MENTOR) {
        mentorsById.set(String(window.AMS_SELECTED_MENTOR.id), window.AMS_SELECTED_MENTOR);
        activeMentor = window.AMS_SELECTED_MENTOR;
    }
})();
