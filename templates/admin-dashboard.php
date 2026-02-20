<div class="wrap font-sans text-gray-800" id="dfcc-app">
    <div class="mb-6 flex justify-between items-center bg-white p-4 rounded-lg shadow-sm">
        <div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Font Clamp Calculator</h1>
            <p class="text-gray-500 text-sm mt-1">Responsive typography generator for modern web design</p>
        </div>
        <div class="flex space-x-3">
             <button id="export-json" class="flex items-center space-x-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-gray-900 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Export</span>
            </button>
            <button id="import-json" class="flex items-center space-x-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-gray-900 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                <span>Import</span>
            </button>
            <input type="file" id="import-json-file" accept="application/json" class="hidden" />
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-12 gap-6">
        
        <!-- Sidebar Controls -->
        <div class="col-span-12 lg:col-span-4 xl:col-span-3 space-y-6">
            
            <!-- Unit & Viewport Settings -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Global Settings</h2>
                </div>
                <div class="p-5 space-y-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-2 uppercase">Unit Type</label>
                        <div class="flex rounded-lg bg-gray-100 p-1">
                            <button id="px-tab" class="w-1/2 py-1.5 text-xs font-bold rounded-md transition-all shadow-sm bg-white text-blue-600">PX</button>
                            <button id="rem-tab" class="w-1/2 py-1.5 text-xs font-bold rounded-md transition-all text-gray-500 hover:text-gray-700">REM</button>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="root-size" class="block text-xs font-medium text-gray-700 mb-1">Root Size (px)</label>
                            <input type="number" id="root-size" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none" value="16">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="min-viewport" class="block text-xs font-medium text-gray-700 mb-1">Min Width (px)</label>
                                <input type="number" id="min-viewport" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none" value="375">
                            </div>
                            <div>
                                <label for="max-viewport" class="block text-xs font-medium text-gray-700 mb-1">Max Width (px)</label>
                                <input type="number" id="max-viewport" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none" value="1100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Font Injection -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Preview Fonts</h2>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label for="preview-font-url" class="block text-xs font-medium text-gray-700 mb-1">Heading Font (WOFF2 URL)</label>
                        <input type="text" id="preview-font-url" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none placeholder-gray-400" placeholder="https://site.com/font.woff2">
                    </div>
                    <div>
                        <label for="preview-font-url-p" class="block text-xs font-medium text-gray-700 mb-1">Body Font (WOFF2 URL)</label>
                        <input type="text" id="preview-font-url-p" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none placeholder-gray-400" placeholder="https://site.com/font.woff2">
                    </div>
                </div>
            </div>

            <!-- CSS Export Output -->
             <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Generated CSS</h2>
                    <button id="copy-all" class="text-xs text-blue-600 hover:text-blue-800 font-medium bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition-colors">Copy All</button>
                </div>
                 <div class="p-2 bg-gray-900">
                     <pre id="generated-code" class="text-xs text-green-400 font-mono whitespace-pre-wrap h-40 overflow-auto custom-scrollbar p-2"></pre>
                 </div>
                 <div class="p-3 bg-gray-50 border-t border-gray-200">
                      <button id="push-to-customizer" class="w-full flex justify-center items-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span>Push to Customizer</span>
                    </button>
                 </div>
            </div>

        </div>

        <!-- Main Workspace -->
        <div class="col-span-12 lg:col-span-8 xl:col-span-9 space-y-6">
            
            <!-- Tabs -->
            <div class="flex space-x-1 bg-gray-200/50 p-1 rounded-xl w-fit">
                <button id="class-tab" class="tab-button px-6 py-2 text-sm font-bold rounded-lg transition-all text-gray-600 hover:text-gray-900 hover:bg-white/50">Class Based</button>
                <button id="tag-tab" class="tab-button px-6 py-2 text-sm font-bold rounded-lg transition-all text-gray-600 hover:text-gray-900 hover:bg-white/50">Tag Based</button>
                <button id="scale-tab" class="tab-button px-6 py-2 text-sm font-bold rounded-lg transition-all text-gray-600 hover:text-gray-900 hover:bg-white/50">Scale Based</button>
            </div>
            
            <!-- Scale Settings Panel (Conditional) -->
             <div id="scale-settings-panel" class="hidden bg-white rounded-xl shadow-sm border border-gray-100 p-5 animate-fade-in-down">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Scale Generation Settings</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Base Size (P)</label>
                        <input type="number" id="scale-p-min-font" step="0.1" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-500">
                    </div>
                     <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Max Size (P)</label>
                        <input type="number" id="scale-p-max-font" step="0.1" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-500">
                    </div>
                     <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Min Ratio</label>
                        <input type="number" id="scale-ratio-min" step="0.01" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-500">
                    </div>
                     <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Max Ratio</label>
                        <input type="number" id="scale-ratio-max" step="0.01" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>

            <!-- Visual Editor & Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-[calc(100vh-200px)] min-h-[600px]">
                
                <!-- Toolbar -->
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                     <h2 id="table-title" class="text-lg font-bold text-gray-800">Typography System</h2>
                     <div class="flex space-x-2">
                         <button id="add-size" class="flex items-center space-x-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-colors shadow-sm shadow-blue-200">
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                             <span>Add Size</span>
                         </button>
                          <button id="reset-defaults" class="text-gray-500 hover:text-gray-700 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors">Reset</button>
                     </div>
                </div>

                <!-- Split View -->
                <div class="flex-1 flex overflow-hidden">
                    
                    <!-- Table Section -->
                    <div class="w-1/2 border-r border-gray-100 flex flex-col overflow-hidden bg-white">
                        <div class="overflow-y-auto flex-1 p-2 custom-scrollbar">
                             <table class="w-full text-left border-collapse">
                                <thead class="sticky top-0 bg-white z-10 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 w-8"></th>
                                        <th class="px-4 py-3" id="name-header">Name</th>
                                        <th class="px-4 py-3 text-right">Min</th>
                                        <th class="px-4 py-3 text-right">Max</th>
                                        <th class="px-4 py-3 w-16"></th>
                                    </tr>
                                </thead>
                                <tbody id="sizes-table" class="divide-y divide-gray-50">
                                    <!-- JS Generated Rows -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="w-1/2 flex flex-col bg-gray-50/30">
                         <div class="px-6 py-4 border-b border-gray-100 sticky top-0 md:bg-gray-50/95 backdrop-blur z-10 flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Live Preview</span>
                            <div class="flex items-center space-x-2">
                                 <span class="text-[10px] bg-gray-200 px-1.5 py-0.5 rounded text-gray-600">Min: <span id="preview-min-width-label">375</span>px</span>
                                 <div class="h-px w-4 bg-gray-300"></div>
                                 <span class="text-[10px] bg-gray-200 px-1.5 py-0.5 rounded text-gray-600">Max: <span id="preview-max-width-label">1100</span>px</span>
                            </div>
                        </div>
                        <div id="preview-container" class="flex-1 p-6 overflow-y-auto custom-scrollbar space-y-4">
                             <!-- JS Generates Previews -->
                        </div>
                    </div>
                </div>

                <!-- Footer / Selected Code -->
                 <div class="bg-gray-900 text-gray-300 p-4 text-xs font-mono border-t border-gray-800 flex justify-between items-center">
                    <span class="truncate max-w-[80%] opacity-70">CSS Output for Selected Item</span>
                    <button id="copy-class" class="text-blue-400 hover:text-blue-300 transition-colors">Copy</button>
                </div>
                 <div class="bg-gray-800 p-0 overflow-hidden h-32 relative group">
                     <pre id="class-code" class="text-xs text-green-400 font-mono p-4 w-full h-full overflow-auto whitespace-pre-wrap selection:bg-blue-500/30"></pre>
                 </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="edit-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-sm border border-gray-200">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                             <div class="mt-3 text-center sm:ml-0 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="edit-modal-title">Edit Typography</h3>
                                <div class="mt-4 space-y-4">
                                     <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1" id="edit-name-label">Name</label>
                                        <input type="text" id="edit-class-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                         <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Min Size</label>
                                            <input type="number" id="edit-min-size" step="0.1" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                        </div>
                                         <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Max Size</label>
                                            <input type="number" id="edit-max-size" step="0.1" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Line Height</label>
                                        <input type="number" id="edit-line-height" step="0.1" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                    </div>
                                </div>
                             </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button" id="save-edit-btn" class="inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">Save Changes</button>
                        <button type="button" id="cancel-edit" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
