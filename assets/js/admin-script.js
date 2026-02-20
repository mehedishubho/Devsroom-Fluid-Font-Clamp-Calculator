document.addEventListener('DOMContentLoaded', function() {
    // Initial Data from Localized Script
    const appData = window.fontClampData || {};
    let settings = appData.settings || {};
    let classSizes = appData.classSizes || [];
    let tagSizes = appData.tagSizes || [];
    let scaleSizes = [];
    
    // State
    let state = {
        unitType: settings.unitType || 'px',
        rootSize: parseFloat(settings.rootSize) || 16,
        minViewport: parseFloat(settings.minViewport) || 375,
        maxViewport: parseFloat(settings.maxViewport) || 1100,
        selectedClassSizeId: parseInt(settings.selectedClassSizeId) || 6,
        selectedTagSizeId: parseInt(settings.selectedTagSizeId) || 1,
        selectedScaleSizeId: parseInt(settings.selectedScaleSizeId) || 7,
        activeTab: settings.activeTab || 'class',
        scalePMinFont: parseFloat(settings.scalePMinFont) || 16,
        scalePMaxFont: parseFloat(settings.scalePMaxFont) || 16,
        scaleRatioMin: parseFloat(settings.scaleRatioMin) || 1.333,
        scaleRatioMax: parseFloat(settings.scaleRatioMax) || 1.4,
        scalePLineHeight: parseFloat(settings.scalePLineHeight) || 1.4,
        previewFontUrl: settings.previewFontUrl || '',
        previewFontUrlP: settings.previewFontUrlP || ''
    };

    let editingSizeId = null;

    // DOM Elements
    const els = {
        tabs: {
            class: document.getElementById('class-tab'),
            tag: document.getElementById('tag-tab'),
            scale: document.getElementById('scale-tab'),
        },
        unitTabs: {
            px: document.getElementById('px-tab'),
            rem: document.getElementById('rem-tab'),
        },
        inputs: {
            rootSize: document.getElementById('root-size'),
            minViewport: document.getElementById('min-viewport'),
            maxViewport: document.getElementById('max-viewport'),
            previewFontUrl: document.getElementById('preview-font-url'),
            previewFontUrlP: document.getElementById('preview-font-url-p'),
            scalePMinFont: document.getElementById('scale-p-min-font'),
            scalePMaxFont: document.getElementById('scale-p-max-font'),
            scaleRatioMin: document.getElementById('scale-ratio-min'),
            scaleRatioMax: document.getElementById('scale-ratio-max'),
        },
        scalePanel: document.getElementById('scale-settings-panel'),
        tableBody: document.getElementById('sizes-table'),
        tableTitle: document.getElementById('table-title'),
        nameHeader: document.getElementById('name-header'),
        previewContainer: document.getElementById('preview-container'),
        generatedCode: document.getElementById('generated-code'),
        classCode: document.getElementById('class-code'),
        previewMinLabel: document.getElementById('preview-min-width-label'),
        previewMaxLabel: document.getElementById('preview-max-width-label'),
        modals: {
            edit: document.getElementById('edit-modal'),
        },
        buttons: {
            addSize: document.getElementById('add-size'),
            reset: document.getElementById('reset-defaults'),
            copyAll: document.getElementById('copy-all'),
            copyClass: document.getElementById('copy-class'),
            saveEdit: document.getElementById('save-edit-btn'),
            cancelEdit: document.getElementById('cancel-edit'),
            pushCustomizer: document.getElementById('push-to-customizer'),
            exportJson: document.getElementById('export-json'),
            importJson: document.getElementById('import-json'),
        }
    };

    // --- Helpers ---

    function getSizes() {
        return state.activeTab === 'class' ? classSizes : (state.activeTab === 'tag' ? tagSizes : scaleSizes);
    }

    function getSelectedId() {
        return state.activeTab === 'class' ? state.selectedClassSizeId : (state.activeTab === 'tag' ? state.selectedTagSizeId : state.selectedScaleSizeId);
    }

    function setSelectedId(id) {
        if (state.activeTab === 'class') state.selectedClassSizeId = id;
        else if (state.activeTab === 'tag') state.selectedTagSizeId = id;
        else state.selectedScaleSizeId = id;
    }

    function generateScaleSizes() {
        scaleSizes = [];
        const tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p'];
        
        let minFontBase = state.unitType === 'px' ? state.scalePMinFont : state.scalePMinFont * state.rootSize; // always calc in px internally if needed, but here logic follows original
        // Actually, let's keep logic consistent with original:
        // Input values in state are stored as they are (User Values).
        // If Unit is REM, user sees REM values.
        
        // We need base values in PX for calculation if we want precise control, 
        // BUT logic acts on "Input Value".
        
        let minFont = state.unitType === 'px' ? state.scalePMinFont : state.scalePMinFont; // / state.rootSize if we were converting back to base 16, but let's assume input is correct for unit
        let maxFont = state.unitType === 'px' ? state.scalePMaxFont : state.scalePMaxFont;

        // If unit is REM, calculations need to be careful? 
        // Original logic:
        // if unitType == 'px': use values directly.
        // if unitType == 'rem': values are small (e.g. 1rem). 
        //   -> minSize = minFont * ratio^level
        //   -> maxSize = maxFont * ratio^level
        //   -> Then convert to PX for display if needed? Or just keep as is?
        //   Original code converted to PX for storage/display if 'rem' was selected during generation?
        //   Re-reading original:
        //   if (tagName === 'p') minSize = scalePMinFont...
        //   else ... minSize = minFont * pow(...)
        //   if (unitType === 'rem') { minSize *= rootSize; maxSize *= rootSize; }
        //   So original scaleSizes ALWAYS stored sizes in PX effectively?
        //   Yes, `scaleSizes` content seems to be always PX in the original buffer logic.
        
        // Let's replicate strict behavior: scaleSizes stored in PX.
        // Inputs:
        // If PX tab active: inputs show PX. 
        // If REM tab active: inputs show REM.
        
        let baseMin = state.scalePMinFont; 
        let baseMax = state.scalePMaxFont;
        if (state.unitType === 'rem') {
             // In REM mode, inputs are REM. Convert to PX for calculation base
             baseMin = baseMin * state.rootSize;
             baseMax = baseMax * state.rootSize;
        }

        for (let i = 0; i < tags.length; i++) {
            const id = i + 1;
            const tagName = tags[i];
            let minSize, maxSize;

            if (tagName === 'p') {
                minSize = baseMin;
                maxSize = baseMax;
            } else {
                const level = 6 - i; // h1 = 6, h6 = 1
                minSize = baseMin * Math.pow(state.scaleRatioMin, level);
                maxSize = baseMax * Math.pow(state.scaleRatioMax, level);
            }

            scaleSizes.push({
                id: id,
                tagName: tagName,
                min: minSize,
                max: maxSize,
                lineHeight: state.scalePLineHeight
            });
        }
    }

    function calculateClamp(minSizePx, maxSizePx) {
        // Clamp Calculation Formula
        // minSizePx and maxSizePx are always fed in PX
        const minViewport = state.minViewport;
        const maxViewport = state.maxViewport;
        
        const slope = (maxSizePx - minSizePx) / (maxViewport - minViewport);
        const yIntercept = minSizePx - slope * minViewport;
        
        const slopeVw = slope * 100;
        
        const minSizeRem = minSizePx / state.rootSize;
        const maxSizeRem = maxSizePx / state.rootSize;
        const yInterceptRem = yIntercept / state.rootSize;
        
        return `clamp(${minSizeRem.toFixed(4)}rem, ${yInterceptRem.toFixed(4)}rem + ${slopeVw.toFixed(4)}vw, ${maxSizeRem.toFixed(4)}rem)`;
    }

    function generateCssBlock(size) {
        const clamp = calculateClamp(size.min, size.max);
        const lh = (size.lineHeight || 1.4).toFixed(2);
        
        if (state.activeTab === 'class') {
            return `.${size.className} {\n  font-size: ${clamp};\n  line-height: ${lh};\n}`;
        } else {
            return `${size.tagName} {\n  font-size: ${clamp};\n  line-height: ${lh};\n}`;
        }
    }

    // --- Renders ---

    function updateUI() {
        // Tab States
        Object.keys(els.tabs).forEach(k => {
            if (k === state.activeTab) els.tabs[k].classList.add('active');
            else els.tabs[k].classList.remove('active');
        });
        
        Object.keys(els.unitTabs).forEach(k => {
             if (k === state.unitType) {
                 els.unitTabs[k].classList.remove('text-gray-500', 'hover:text-gray-700');
                 els.unitTabs[k].classList.add('bg-white', 'text-blue-600', 'shadow-sm');
             } else {
                 els.unitTabs[k].classList.add('text-gray-500', 'hover:text-gray-700');
                 els.unitTabs[k].classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
             }
        });

        // Visibility
        if (state.activeTab === 'scale') {
            els.scalePanel.classList.remove('hidden');
            els.buttons.addSize.classList.add('hidden'); // Cannot add size in scale mode manually?
            els.buttons.addSize.parentElement.classList.add('hidden'); // Hide container for clearer UI? actually Add size is specifically disabled in original
        } else {
            els.scalePanel.classList.add('hidden');
            els.buttons.addSize.classList.remove('hidden');
             els.buttons.addSize.parentElement.classList.remove('hidden');
        }

        // Labels
        els.tableTitle.textContent = state.activeTab === 'class' ? 'Class Based Sizes' : (state.activeTab === 'tag' ? 'Tag Based Sizes' : 'Scale Based Sizes');
        els.nameHeader.textContent = state.activeTab === 'class' ? 'Class Name' : 'Tag';
        
        els.previewMinLabel.textContent = state.minViewport;
        els.previewMaxLabel.textContent = state.maxViewport;

        renderTable();
        renderPreview();
        renderCode();
    }

    function renderTable() {
        const sizes = getSizes();
        els.tableBody.innerHTML = '';
        const selectedId = getSelectedId();

        sizes.forEach(size => {
            const tr = document.createElement('tr');
            tr.className = `size-row group hover:bg-gray-50 border-b border-gray-50 last:border-0 transition-colors cursor-pointer ${size.id === selectedId ? 'bg-blue-50/50 hover:bg-blue-50' : ''}`;
            
            // Display values
            let minDisplay, maxDisplay;
            if (state.unitType === 'px') {
                minDisplay = size.min.toFixed(1) + 'px';
                maxDisplay = size.max.toFixed(1) + 'px';
            } else {
                minDisplay = (size.min / state.rootSize).toFixed(2) + 'rem';
                maxDisplay = (size.max / state.rootSize).toFixed(2) + 'rem';
            }

            const name = state.activeTab === 'class' ? size.className : size.tagName;
            const isScaleP = state.activeTab === 'scale' && size.tagName === 'p';
            const canEdit = state.activeTab !== 'scale' || isScaleP;

            tr.innerHTML = `
                <td class="px-4 py-3 text-gray-400 cursor-move"><svg class="w-4 h-4 opacity-0 group-hover:opacity-100 ${state.activeTab === 'scale' ? 'hidden' : ''}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg></td>
                <td class="px-4 py-3 font-medium text-sm text-gray-900">${name}</td>
                <td class="px-4 py-3 text-right text-xs text-gray-600 font-mono">${minDisplay}</td>
                <td class="px-4 py-3 text-right text-xs text-gray-600 font-mono">${maxDisplay}</td>
                <td class="px-4 py-3 flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    ${canEdit ? `<button class="edit-btn text-blue-500 hover:text-blue-700 p-1 rounded-md hover:bg-blue-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg></button>` : ''}
                    ${state.activeTab !== 'scale' ? `<button class="delete-btn text-red-500 hover:text-red-700 p-1 rounded-md hover:bg-red-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>` : ''}
                </td>
            `;

            // Events
            tr.addEventListener('click', (e) => {
                if (e.target.closest('.edit-btn') || e.target.closest('.delete-btn')) return;
                setSelectedId(size.id);
                updateUI(); // re-render to show selection
            });

            const editBtn = tr.querySelector('.edit-btn');
            if (editBtn) {
                editBtn.addEventListener('click', () => openEditModal(size.id));
            }
            
            const deleteBtn = tr.querySelector('.delete-btn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', () => {
                    if(confirm('Delete ' + name + '?')) {
                        deleteSize(size.id);
                    }
                });
            }

            els.tableBody.appendChild(tr);
        });
    }

    function renderPreview() {
        const sizes = getSizes();
        els.previewContainer.innerHTML = '';
        const selectedId = getSelectedId();

        sizes.forEach(size => {
           const div = document.createElement('div');
           const selected = size.id === selectedId;
           div.className = `p-4 rounded-xl border transition-all cursor-pointer ${selected ? 'border-blue-500 bg-white shadow-md ring-1 ring-blue-500' : 'border-gray-200 bg-white hover:border-blue-300'}`;
           
           const name = state.activeTab === 'class' ? size.className : size.tagName;
           const isP = (state.activeTab === 'tag' && size.tagName === 'p') || (state.activeTab === 'scale' && size.tagName === 'p');
           
           // Font Styling
           let fontStyle = '';
           if (state.previewFontUrl && !isP) fontStyle = 'font-family: "CustomHeadingFont", sans-serif;';
           if (state.previewFontUrlP && isP) fontStyle = 'font-family: "CustomBodyFont", sans-serif;';

           div.innerHTML = `
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold uppercase text-gray-500 tracking-wider">${name}</span>
                    ${selected ? '<span class="flex h-2 w-2 rounded-full bg-blue-500"></span>' : ''}
                </div>
                <div class="flex items-baseline space-x-4">
                    <div class="flex-1">
                        <p class="preview-text text-gray-900 truncate" style="font-size: ${size.min}px; line-height: ${size.lineHeight}; ${fontStyle}">${name} - Min</p>
                    </div>
                    <div class="w-px h-8 bg-gray-100"></div>
                     <div class="flex-1 text-right">
                        <p class="preview-text text-gray-900 truncate" style="font-size: ${size.max}px; line-height: ${size.lineHeight}; ${fontStyle}">${name} - Max</p>
                    </div>
                </div>
           `;
           
           div.addEventListener('click', () => {
               setSelectedId(size.id);
               updateUI();
           });

           els.previewContainer.appendChild(div);
        });

        // Apply custom fonts if needed
        applyCustomFonts();
    }

    function renderCode() {
        const sizes = getSizes();
        // Generated Code (All)
        const allCode = sizes.map(s => generateCssBlock(s)).join('\n\n');
        els.generatedCode.textContent = `html { font-size: ${state.rootSize}px; }\n\n` + allCode;

        // Selected Code
        const selectedId = getSelectedId();
        const selectedSize = sizes.find(s => s.id === selectedId);
        if (selectedSize) {
            els.classCode.textContent = generateCssBlock(selectedSize);
        } else {
            els.classCode.textContent = "/* No items selected */";
        }
    }

    function applyCustomFonts() {
        // Simple style injection
        let style = document.getElementById('dfcc-custom-fonts');
        if (!style) {
            style = document.createElement('style');
            style.id = 'dfcc-custom-fonts';
            document.head.appendChild(style);
        }
        
        let css = '';
        if (state.previewFontUrl) {
            css += `@font-face { font-family: 'CustomHeadingFont'; src: url('${state.previewFontUrl}') format('woff2'); }\n`;
        }
        if (state.previewFontUrlP) {
            css += `@font-face { font-family: 'CustomBodyFont'; src: url('${state.previewFontUrlP}') format('woff2'); }\n`;
        }
        style.textContent = css;
    }

    // --- Actions ---

    function deleteSize(id) {
        if (state.activeTab === 'class') {
            classSizes = classSizes.filter(s => s.id !== id);
        } else if (state.activeTab === 'tag') {
            tagSizes = tagSizes.filter(s => s.id !== id);
        } else {
            return; // Cannot delete from scale manually
        }
        // Save
        saveSizes();
        updateUI();
    }

    function addSize() {
        if (state.activeTab === 'class') {
            const nextId = (Math.max(...classSizes.map(s => s.id), 0) || 0) + 1;
            const newSize = {
                id: nextId,
                className: `custom-${nextId}`,
                min: 16,
                max: 20,
                lineHeight: 1.4
            };
            classSizes.push(newSize);
            state.selectedClassSizeId = nextId;
        } else if (state.activeTab === 'tag') {
            const nextId = (Math.max(...tagSizes.map(s => s.id), 0) || 0) + 1;
            const newSize = {
                id: nextId,
                tagName: `h${nextId}`, // simplified
                min: 16,
                max: 20,
                lineHeight: 1.4
            };
            tagSizes.push(newSize);
            state.selectedTagSizeId = nextId;
        }
        saveSizes();
        openEditModal(state.activeTab === 'class' ? state.selectedClassSizeId : state.selectedTagSizeId);
        updateUI();
    }

    function openEditModal(id) {
        const sizes = getSizes();
        const size = sizes.find(s => s.id === id);
        if (!size) return;

        editingSizeId = id;
        document.getElementById('edit-class-name').value = state.activeTab === 'class' ? size.className : size.tagName;
        
        if (state.unitType === 'px') {
            document.getElementById('edit-min-size').value = size.min;
            document.getElementById('edit-max-size').value = size.max;
        } else {
            document.getElementById('edit-min-size').value = (size.min / state.rootSize).toFixed(2);
            document.getElementById('edit-max-size').value = (size.max / state.rootSize).toFixed(2);
        }
        
        document.getElementById('edit-line-height').value = size.lineHeight || 1.4;
        
        // Label update
        document.getElementById('edit-name-label').textContent = state.activeTab === 'class' ? 'Class Name' : 'Tag';
        
        els.modals.edit.classList.remove('hidden');
    }

    function closeEditModal() {
        els.modals.edit.classList.add('hidden');
        editingSizeId = null;
    }

    function saveEdit() {
        if (!editingSizeId) return;
        const sizes = getSizes();
        const size = sizes.find(s => s.id === editingSizeId);
        if (!size) return;

        const nameInput = document.getElementById('edit-class-name').value;
        const minInput = parseFloat(document.getElementById('edit-min-size').value) || 0;
        const maxInput = parseFloat(document.getElementById('edit-max-size').value) || 0;
        const lhInput = parseFloat(document.getElementById('edit-line-height').value) || 1.4;

        if (state.activeTab === 'class') size.className = nameInput;
        else size.tagName = nameInput;

        if (state.unitType === 'px') {
            size.min = minInput;
            size.max = maxInput;
        } else {
            size.min = minInput * state.rootSize;
            size.max = maxInput * state.rootSize;
        }

        size.lineHeight = lhInput;

        // If editing P in scale, update scale settings too!
        if (state.activeTab === 'scale' && size.tagName === 'p') {
            // Update global scale settings from this edit
            state.scalePMinFont = state.unitType === 'px' ? minInput : (minInput * state.rootSize); // store raw input value basically? 
            // Wait, state expects certain format for storing settings
            // Let's store in logical unit? No, store in raw numbers that inputs expect?
            // Actually `scalePMinFont` in state seems to be just a number. 
            // Let's stick to PX in state for consistency in calculation.
            state.scalePMinFont = size.min;
            state.scalePMaxFont = size.max;
            state.scalePLineHeight = lhInput;
            
            // Re-generate scale
            generateScaleSizes();
        }

        if (state.activeTab !== 'scale') saveSizes();
        saveSettings();
        updateUI();
        closeEditModal();
    }

    // --- Backend Sync ---

    function saveSettings() {
        const formData = new URLSearchParams();
        formData.append('action', 'save_font_clamp_settings');
        formData.append('nonce', appData.nonce);
        formData.append('settings', JSON.stringify(state));

        fetch(appData.ajaxUrl, {
            method: 'POST',
            body: formData,
            headers: {'Content-Type': 'application/x-www-form-urlencoded'}
        });
    }

    function saveSizes() {
        const formData = new URLSearchParams();
        formData.append('action', 'save_font_clamp_sizes');
        formData.append('nonce', appData.nonce);
        formData.append('class_sizes', JSON.stringify(classSizes));
        formData.append('tag_sizes', JSON.stringify(tagSizes));

        fetch(appData.ajaxUrl, {
            method: 'POST',
            body: formData,
            headers: {'Content-Type': 'application/x-www-form-urlencoded'}
        });
    }

    // --- Listeners ---

    // Tabs
    els.tabs.class.onclick = () => { state.activeTab = 'class'; saveSettings(); updateUI(); };
    els.tabs.tag.onclick = () => { state.activeTab = 'tag'; saveSettings(); updateUI(); };
    els.tabs.scale.onclick = () => { state.activeTab = 'scale'; generateScaleSizes(); saveSettings(); updateUI(); };

    els.unitTabs.px.onclick = () => { state.unitType = 'px'; saveSettings(); updateUI(); };
    els.unitTabs.rem.onclick = () => { state.unitType = 'rem'; saveSettings(); updateUI(); };

    // Inputs
    ['rootSize', 'minViewport', 'maxViewport'].forEach(key => {
        els.inputs[key].addEventListener('input', (e) => {
            state[key] = parseFloat(e.target.value) || 0;
            if (state.activeTab === 'scale') generateScaleSizes();
            saveSettings();
            updateUI();
        });
    });

    // Preview Fonts
    ['previewFontUrl', 'previewFontUrlP'].forEach(key => {
        els.inputs[key].addEventListener('change', (e) => { // Change on blur/enter to avoid hammering
            state[key] = e.target.value;
            saveSettings();
            updateUI();
        });
    });

    // Scale Inputs
    ['scalePMinFont', 'scalePMaxFont', 'scaleRatioMin', 'scaleRatioMax'].forEach(key => {
        els.inputs[key].addEventListener('input', (e) => {
             // In REM mode, user inputs REM. We store expected logical value.
             // Wait, state expects raw number. 
             // Logic in generateScaleSizes handles unit conversion from state.
             state[key] = parseFloat(e.target.value) || 0;
             generateScaleSizes();
             saveSettings();
             updateUI();
        });
    });

    // Buttons
    els.buttons.addSize.onclick = addSize;
    els.buttons.saveEdit.onclick = saveEdit;
    els.buttons.cancelEdit.onclick = closeEditModal;

    els.buttons.copyAll.onclick = function() {
        navigator.clipboard.writeText(els.generatedCode.textContent);
        this.textContent = 'Copied!';
        setTimeout(() => this.textContent = 'Copy All', 1500);
    };
    
    // Init inputs from state
    function initInputs() {
        els.inputs.rootSize.value = state.rootSize;
        els.inputs.minViewport.value = state.minViewport;
        els.inputs.maxViewport.value = state.maxViewport;
        els.inputs.previewFontUrl.value = state.previewFontUrl;
        els.inputs.previewFontUrlP.value = state.previewFontUrlP;
        
        els.inputs.scalePMinFont.value = state.scalePMinFont;
        els.inputs.scalePMaxFont.value = state.scalePMaxFont;
        els.inputs.scaleRatioMin.value = state.scaleRatioMin;
        els.inputs.scaleRatioMax.value = state.scaleRatioMax;
    }

    if (state.activeTab === 'scale') generateScaleSizes();
    initInputs();
    updateUI();

});
