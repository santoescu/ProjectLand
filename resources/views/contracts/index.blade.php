<x-layouts.app :title="__('Contract')">
    @include('partials.tittle', [
        'title' => __('Contracts'),
        'subheading' => __('Management of registered :name',['name'=> __('contracts')])
    ])
    <style>
        .subproject-field{
            display:flex;
            flex-direction:column;
            gap:.5rem;
        }

        .subproject-field .sp-label{ order: 1; }

        .subproject-field .hs-select{ order: 2; }

        .subproject-field .hs-dropdown{ order: 3; }

        .subproject-field .sp-select{ order: 4; }

        .budget-row {
            grid-template-columns: 45% 20% 30% 5%;
        }

        @media (min-width: 640px) {
            .budget-row > .hs-select button,
            .budget-row > [data-hs-select-toggle] {
                border-top-right-radius: 0 !important;
                border-bottom-right-radius: 0 !important;
            }
        }
    </style>
    @php
        $userRole = Auth::user()->role;
        $userId = Auth::id();
        $lockedProjectId = (string) ($effectiveProjectId ?? '');
        $selectedProjectIsInactive = filled(data_get($selectedProject ?? null, 'id')) && data_get($selectedProject ?? null, 'status') === 'inactive';
        $chartAccountsForFront = $chartAccounts->map(fn ($chartAccount) => [
            'id' => (string) $chartAccount->_id,
            'name' => $chartAccount->name,
        ])->values();
        $projectsForFront = $projects->map(function ($project) {
            return [
                'id' => (string) $project->_id,
                'name' => $project->name,
                'subprojects' => is_array($project->subprojects ?? null) ? $project->subprojects : [],
            ];
        })->values();
        $contractSelectConfig = [
            'hasSearch' => true,
            'optionAllowEmptyOption' => true,
            'minSearchLength' => 3,
            'searchPlaceholder' => __('Search'),
            'searchClasses' => 'block w-full sm:text-sm border-gray-200 rounded-lg focus:border-blue-500 focus:ring-blue-500 before:absolute before:inset-0 before:z-1 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3',
            'searchWrapperClasses' => 'bg-white p-2 -mx-1 sticky top-0 dark:bg-neutral-700',
            'placeholder' => __('Select'),
            'toggleTag' => '<button type="button" aria-expanded="false"><span class="me-2" data-icon></span><span class="text-gray-800 dark:text-neutral-200 " data-title></span></button>',
            'toggleClasses' => 'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600',
            'dropdownClasses' => 'mt-2 max-h-72 pb-1 px-1 space-y-0.5 z-20 w-full bg-white border border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-700 dark:border-neutral-700',
            'optionClasses' => 'py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-700 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800',
            'optionTemplate' => '<div class="flex justify-between items-center w-full"><span data-title></span><span class="hidden hs-selected:block"><svg class="shrink-0 size-3.5 text-black dark:text-white" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span></div>',
            'extraMarkup' => [
                '<div class="hidden hs-error:block absolute top-1/2 end-8 -translate-y-1/2"><svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg></div>',
                '<div class="absolute top-1/2 end-3 -translate-y-1/2"><svg class="shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 " xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg></div>',
            ],
        ];
        $budgetSelectConfig = $contractSelectConfig;
        $budgetSelectConfig['toggleClasses'] = str_replace('rounded-lg', 'rounded-s-lg rounded-e-none', $budgetSelectConfig['toggleClasses']);
    @endphp

    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
            <div class="p-1.5 min-w-full inline-block align-middle">
                <div class="border border-gray-200 rounded-lg divide-y divide-gray-200 dark:border-neutral-700 dark:divide-neutral-700">
                    <div class="py-3 px-4 flex justify-between items-center gap-4">
                        <div class="relative max-w-xs">
                            <label class="sr-only">{{__('Search')}}</label>
                            <flux:input name="hs-table-with-pagination-search" id="hs-table-with-pagination-search"  icon="magnifying-glass" placeholder="{{__('Search')}}"/>
                        </div>

                        @unless($selectedProjectIsInactive)
                            <a href="{{ route('contracts.create') }}">
                                <flux:button variant="filled" icon="plus">{{__('New')}}</flux:button>
                            </a>
                        @endunless
                    </div>
                    <div class="overflow-hidden">
                        <table class="min-w-full table-fixed divide-y divide-gray-200 dark:divide-neutral-700"  id="contractsTable">
                            <thead class="bg-gray-50 dark:bg-neutral-700">
                            <tr>

                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Name')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Vendor')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Project')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Subproject')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Compensation')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Available budget')}}</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Insurance')}}</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">{{__('Actions')}}</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                            @forelse ($contracts as $contract)
                                <tr >
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 break-words dark:text-neutral-200">{{ $contract->name }}</td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 break-words dark:text-neutral-200">{{ $contract->contractor->company_name ?? '' }}</td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 break-words dark:text-neutral-200">{{ $contract->project->name ?? '' }}</td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 break-words dark:text-neutral-200">{{ $contract->subproject ?? '' }}</td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $contract->compensation_formatted }}</td>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $contract->remaining_budget_total_formatted }}</td>
                                    @php
                                        $contractorInsurances = optional($contract->contractor)->insurances ?? collect();
                                        $nearestInsurance = $contractorInsurances->where('status', '!=', 'expired')->sortBy('expiration_date')->first()
                                            ?? $contractorInsurances->where('status', 'expired')->sortByDesc('expiration_date')->first();
                                    @endphp
                                    <td class="px-4 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200">
                                        @if ($nearestInsurance)
                                            <flux:badge :color="$nearestInsurance->status_color" inset="top bottom">{{ $nearestInsurance->status_label }}</flux:badge>
                                        @else
                                            <span class="text-gray-400 dark:text-neutral-500">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 flex justify-center gap-2">


                                        <flux:button
                                            size="sm"
                                            variant="primary"
                                            icon="pencil-square"
                                            onclick='openEditModal({{$contract}})'>

                                        </flux:button>

                                        @if (in_array($userRole, ['accounting_assistant','director','admin']) )
                                            <a href="{{ route('contracts.show', $contract) }}">
                                                <flux:button
                                                    size="sm"
                                                    variant="primary"
                                                    icon="document-text">
                                                </flux:button>
                                            </a>
                                            <a href="">
                                                <flux:button
                                                    size="sm"
                                                    variant="primary"
                                                    icon="document-plus">
                                                </flux:button>
                                            </a>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                            @endforelse


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div id="edit-contract" class="hs-overlay hs-overlay-open:translate-x-0 hidden translate-x-full fixed top-0 end-0 transition-all duration-300 transform h-full max-w-2xl w-full z-80 bg-white border-e border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 flex flex-col" role="dialog" tabindex="-1" aria-labelledby="edit-contract-label">
        <div class="shrink-0 flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
            <h3 id="edit-contract-label" class="font-bold text-gray-800 dark:text-white">
                {{ __("Edit :name", ['name' => __('Contract')]) }}
            </h3>
            <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400 dark:focus:bg-neutral-600" aria-label="Close" data-hs-overlay="#edit-contract">
                <span class="sr-only">Close</span>
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-4">
            <form id="editContractForm" method="POST" action="" class="space-y-6">
                @csrf
                @method('PUT')

                <flux:input label="{{__('Name')}}" id="name" name="name" :value="old('name')" />


                <div data-flux-field class="relative {{ $errors->has('contractor_id') ? 'error' : '' }}">
                    <label for="contractor_id"  class="block text-base text-gray-700 dark:text-neutral-200">
                        {{ __('Vendor') }}
                    </label>
                    <select data-hs-select='{
                      "hasSearch": true,
                      "optionAllowEmptyOption": true,
                      "minSearchLength": 3,
                      "searchPlaceholder": "{{__('Search')}}",
                      "searchClasses": "block w-full sm:text-sm border-gray-200 rounded-lg focus:border-blue-500 focus:ring-blue-500 before:absolute before:inset-0 before:z-1 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 py-1.5 sm:py-2 px-3",
                      "searchWrapperClasses": "bg-white p-2 -mx-1 sticky top-0 dark:bg-neutral-700",
                      "placeholder": "{{__('Select')}}",
                      "toggleTag": "<button type=\"button\" aria-expanded=\"false\"><span class=\"me-2\" data-icon></span><span class=\"text-gray-800 dark:text-neutral-200 \" data-title></span></button>",
                      "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex gap-x-2 text-nowrap w-full cursor-pointer bg-white border border-gray-200 rounded-lg text-start text-sm focus:outline-hidden focus:ring-2 focus:ring-blue-500 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-neutral-600",
                      "dropdownClasses": "mt-2 max-h-72 pb-1 px-1 space-y-0.5 z-20 w-full bg-white border border-gray-200 rounded-lg overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500 dark:bg-neutral-700 dark:border-neutral-700",
                      "optionClasses": "py-2 px-4 w-full text-sm text-gray-800 cursor-pointer hover:bg-gray-100 rounded-lg focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-700 dark:hover:bg-neutral-800 dark:text-neutral-200 dark:focus:bg-neutral-800",
                      "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-black dark:text-white\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
                      "extraMarkup": [
                        "<div class=\"hidden hs-error:block absolute top-1/2 end-8 -translate-y-1/2\"><svg class=\"shrink-0 size-4 text-red-500\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><circle cx=\"12\" cy=\"12\" r=\"10\"/><line x1=\"12\" x2=\"12\" y1=\"8\" y2=\"12\"/><line x1=\"12\" x2=\"12.01\" y1=\"16\" y2=\"16\"/></svg></div>",
                        "<div class=\"absolute top-1/2 end-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-gray-500 dark:text-neutral-500 \" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
                        ]
                      }' id="contractor_id" name="contractor_id" :value="old('contractor_id')">
                        <option value=""></option>
                        @foreach($contractors as $contractor)
                            <option value="{{ $contractor->_id }}" {{ old('contractor_id') == $contractor->_id ? 'selected' : '' }}>{{ $contractor->company_name }} - {{ $contractor->contact_name }}</option>
                        @endforeach

                    </select>
                    @error('contractor_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div x-data="editContractSubprojectSelect({
                        projects: @js($projectsForFront),
                        initialProjectId: @js($lockedProjectId ?: old('project_id')),
                        initialSubproject: @js(old('subproject'))
                    })"
                     x-init="init()">

                    <div data-flux-field class="relative {{ $errors->has('project_id') ? 'error' : '' }}" wire:ignore>
                        <label for="project_id" class="block text-base text-gray-700 dark:text-neutral-200">
                            {{ __('Project') }}
                        </label>
                        @if($lockedProjectId)
                            <input type="hidden" name="project_id" value="{{ $lockedProjectId }}">
                        @endif
                        <select
                            id="project_id"
                            name="{{ $lockedProjectId ? '' : 'project_id' }}"
                            class="hidden"
                            data-hs-select='@json($contractSelectConfig)'
                            @change="onProjectChange($event.target.value)"
                            {{ $lockedProjectId ? 'disabled' : '' }}>
                            <option value=""></option>
                            @foreach($projects as $project)
                                <option value="{{ $project->_id }}" {{ ($lockedProjectId ?: old('project_id')) == $project->_id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                        </select>
                        @error('project_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div x-show="showSubproject" x-cloak class="mt-4 subproject-field" wire:ignore>
                        <label class="block text-base text-gray-700 dark:text-neutral-200 mb-2 sp-label">
                            {{ __('Subproject') }}
                        </label>

                        <div id="edit_subproject_toggle" class="w-full sp-toggle"></div>

                        <select id="subproject" name="subproject" class="hidden sp-select" data-hs-select='@json($contractSelectConfig)'>
                            <option value=""></option>
                        </select>
                        @error('subproject')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div data-flux-field>
                    <label for="compensation" class="block text-base text-gray-700 dark:text-neutral-200">{{ __('Compensation') }}</label>
                    <div class="relative">
                        <input type="text" id="compensation" name="compensation" class="w-full rounded-lg border border-gray-200 bg-white py-3 ps-9 pe-3 text-sm text-gray-800 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-200" value="{{ str_replace('$', '', old('compensation', '')) }}" placeholder="0.00" readonly>
                        <div class="absolute inset-y-0 inset-s-0 flex items-center pointer-events-none ps-3">
                            <span class="text-gray-500 dark:text-neutral-400">$</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <label class="block text-base text-gray-700 dark:text-neutral-200">
                            {{ __('Budget Code') }} / {{ __('Concept') }} / {{ __('Budget') }}
                        </label>
                        <button type="button"
                                onclick="addEditBudgetRow()"
                                class="py-1.5 px-2 inline-flex items-center gap-x-1 text-xs font-medium rounded-full border border-dashed border-gray-200 bg-white text-gray-800 hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5v14"></path>
                            </svg>
                            {{ __('Add') }}
                        </button>
                    </div>
                    <div id="editBudgetRows" class="space-y-3"></div>
                </div>

                {{-- Change Order Budgets --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <label class="block text-base text-gray-700 dark:text-neutral-200">
                            {{ __('Change Order') }} / {{ __('Concept') }} / {{ __('Budget') }}
                        </label>
                        <button type="button"
                                onclick="addEditCOBudgetRow()"
                                class="py-1.5 px-2 inline-flex items-center gap-x-1 text-xs font-medium rounded-full border border-dashed border-gray-200 bg-white text-gray-800 hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                            <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5v14"></path>
                            </svg>
                            {{ __('Add') }}
                        </button>
                    </div>
                    <div id="editCOBudgetRows" class="space-y-3"></div>
                </div>

                <div id="formErrors" class="text-red-500 text-sm"></div>
                <div class="flex gap-3">

                    <flux:spacer />
                    <flux:button type="submit" icon="archive-box-arrow-down" variant="primary"></flux:button>

                    <flux:button
                        type="button"
                        icon="archive-box-x-mark"
                        variant="danger"
                        onclick="HSOverlay.open('#confirm-delete-contract-modal')">
                    </flux:button>

                </div>
            </form>
        </div>
    </div>


    <div id="confirm-delete-contract-modal"
         class="hs-overlay hidden size-full fixed top-0 start-0 z-80 overflow-x-hidden overflow-y-auto pointer-events-none"
         role="dialog"
         tabindex="-1"
         aria-labelledby="confirm-delete-contract-label"
         wire:ignore>

        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-56px)] flex items-center">
            <div class="w-full flex flex-col bg-white border border-gray-200 shadow-2xs rounded-xl pointer-events-auto dark:bg-neutral-800 dark:border-neutral-700 dark:shadow-neutral-700/70">

                <!-- Header -->
                <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-neutral-700">
                    <h3 id="confirm-delete-contract-label" class="font-bold text-gray-800 dark:text-white">
                        {{ __("Delete :name?", ['name' => __('Contract')]) }}
                    </h3>

                    <button type="button"
                            class="size-8 inline-flex justify-center items-center rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-hidden dark:bg-neutral-700 dark:hover:bg-neutral-600 dark:text-neutral-400"
                            aria-label="Close"
                            data-hs-overlay="#confirm-delete-contract-modal">
                        <span class="sr-only">Close</span>
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-8 sm:px-8 sm:py-10 text-center">
                    <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <flux:icon.trash />
                    </div>

                    <p class="text-base sm:text-lg font-medium text-gray-800 dark:text-white">
                        {{ __("You're about to delete this :name.", ['name' => __('Contract')]) }}
                    </p>

                    <p class="mt-2 text-sm sm:text-base text-gray-500 dark:text-neutral-300">
                        {{ __('This action cannot be reversed.') }}
                    </p>
                </div>

                <!-- Footer -->
                <div class="flex justify-end items-center gap-x-3 py-4 px-5 border-t border-gray-200 dark:border-neutral-700">

                    <button type="button"
                            data-hs-overlay="#confirm-delete-contract-modal"
                            class="inline-flex items-center justify-center gap-x-2 min-w-[110px] py-2.5 px-4 text-sm font-semibold rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700">

                        {{ __('Close') }}
                    </button>

                    <form id="deleteContractForm" action="" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-x-2 min-w-[110px] py-2.5 px-4 text-sm font-semibold rounded-lg border border-red-600 bg-red-600 text-white hover:bg-red-700 transition dark:bg-red-500 dark:border-red-500 dark:hover:bg-red-600">

                            <flux:icon.archive-box-x-mark />

                            {{ __('Delete') }}
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>




    @include('partials.datatable-pagination')

    @push('scripts')
        @include('contracts.partials.name-suggestion', ['formSelector' => '#editContractForm'])
        <script>
            window.contractChartAccountOptions = @json($chartAccountsForFront);
            window.contractBudgetSelectConfig = @json($budgetSelectConfig);
            window.lockedContractProjectId = @json($lockedProjectId);
            window.contractProjectsForFront = @json($projectsForFront);

            document.addEventListener('alpine:init', () => {
                Alpine.data('editContractSubprojectSelect', ({ projects, initialProjectId, initialSubproject }) => ({
                    projects,
                    showSubproject: false,

                    init() {
                        window.editContractSubprojectSelect = this;

                        if (initialProjectId) {
                            this.onProjectChange(initialProjectId, initialSubproject);
                        }
                    },

                    loadedProjectId: null,
                    loadedSubproject: '',

                    onProjectChange(projectId, subprojectToSelect = null) {
                        projectId = String(projectId ?? '');

                        // El setValue programatico del select de proyecto dispara un @change sin subproyecto;
                        // si es el mismo proyecto ya cargado, conservamos el subproyecto del contrato.
                        if (subprojectToSelect === null && projectId === this.loadedProjectId) {
                            subprojectToSelect = this.loadedSubproject;
                        }

                        this.loadedProjectId = projectId;
                        this.loadedSubproject = subprojectToSelect ?? '';

                        const project = this.projects.find(item => String(item.id) === projectId);
                        const subprojects = project && Array.isArray(project.subprojects) ? [...project.subprojects] : [];
                        const selected = this.loadedSubproject;

                        // Si el contrato tiene un subproyecto que ya no esta en la lista, igual se muestra.
                        if (selected && !subprojects.includes(selected)) {
                            subprojects.push(selected);
                        }

                        this.showSubproject = subprojects.length > 0;

                        this.$nextTick(() => {
                            if (!this.showSubproject) {
                                this.clearSubproject();
                                return;
                            }

                            this.fillSubprojectOptions(subprojects);
                            this.reInitHSSelect('#subproject');
                            this.setHSSelectValue('#subproject', selected);
                        });
                    },

                    fillSubprojectOptions(subprojects) {
                        const el = document.querySelector('#subproject');
                        if (!el) return;

                        el.innerHTML = '<option value=""></option>' + subprojects
                            .map(subproject => `<option value="${this.escapeHtml(subproject)}">${this.escapeHtml(subproject)}</option>`)
                            .join('');
                    },

                    clearSubproject() {
                        const el = document.querySelector('#subproject');
                        if (el) el.value = '';
                        this.setHSSelectValue('#subproject', '');
                    },

                    reInitHSSelect(selector) {
                        if (!window.HSSelect) return;

                        const el = document.querySelector(selector);
                        if (!el) return;

                        const inst = window.HSSelect.getInstance(el);
                        if (inst && typeof inst.destroy === 'function') inst.destroy();

                        const toggleHolder = document.querySelector('#edit_subproject_toggle');
                        if (toggleHolder) toggleHolder.innerHTML = '';

                        new window.HSSelect(el);
                    },

                    setHSSelectValue(selector, value) {
                        const el = document.querySelector(selector);
                        if (!el) return;

                        if (!window.HSSelect) {
                            el.value = value || '';
                            return;
                        }

                        const inst = window.HSSelect.getInstance(el);
                        if (inst && typeof inst.setValue === 'function') {
                            inst.setValue(value || '');
                        } else {
                            el.value = value || '';
                            el.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    },

                    escapeHtml(str) {
                        return String(str)
                            .replaceAll('&', '&amp;')
                            .replaceAll('<', '&lt;')
                            .replaceAll('>', '&gt;')
                            .replaceAll('"', '&quot;')
                            .replaceAll("'", '&#039;');
                    }
                }));
            });

            window.addEditBudgetRow = function (budget = {}, updateDuplicates = true) {
                const rows = document.getElementById('editBudgetRows');
                const index = rows.querySelectorAll('.budget-row').length;
                const selectedChartAccountId = String(budget.chartAccount_id ?? '');
                const options = window.contractChartAccountOptions
                    .map(account => {
                        const selected = String(account.id) === selectedChartAccountId ? 'selected' : '';
                        return `<option value="${escapeContractHtml(account.id)}" ${selected}>${escapeContractHtml(account.name)}</option>`;
                    })
                    .join('');

                const remaining = budget.remaining ?? budget.budget ?? 0;
                const spent = budget.spent ?? 0;

                rows.insertAdjacentHTML('beforeend', `
                    <div class="budget-row grid grid-cols-1 items-start">
                        <div>
                            <select name="contract_budgets[${index}][chartAccount_id]" class="budget-account hidden">
                                <option value=""></option>${options}
                            </select>
                            <div class="mt-1 flex flex-wrap gap-x-2 gap-y-0 text-[11px] leading-tight text-gray-500 dark:text-neutral-400">
                                <span>{{ __('Available budget') }}: ${formatContractMoney(remaining)}</span>
                                <span>{{ __('Spent') }}: ${formatContractMoney(spent)}</span>
                            </div>
                        </div>
                        <input type="text" name="contract_budgets[${index}][concept]" value="${escapeContractHtml(budget.concept ?? '')}" class="budget-concept h-[46px] w-full rounded-none border border-t-0 border-gray-200 bg-white px-3 text-sm text-gray-800 focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-white disabled:text-gray-800 sm:border-s-0 sm:border-t sm:border-e-0 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-200 dark:disabled:bg-neutral-700 dark:disabled:text-neutral-200" disabled>
                        <div class="budget-amount-wrap relative h-[46px]">
                            <input type="text" inputmode="decimal" name="contract_budgets[${index}][budget]" value="${escapeContractHtml(formatContractMoneyInputWhileTyping(budget.budget ?? ''))}" class="budget-amount h-[46px] w-full rounded-none border border-t-0 border-gray-200 bg-white ps-9 pe-3 text-sm text-gray-800 focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:border-t dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-200" placeholder="0.00">
                            <div class="absolute inset-y-0 inset-s-0 flex items-center pointer-events-none ps-3">
                                <span class="text-gray-500 dark:text-neutral-400">$</span>
                            </div>
                        </div>
                        <button type="button" class="h-[46px] rounded-b-lg border border-t-0 border-gray-200 text-gray-700 hover:bg-gray-50 sm:rounded-s-none sm:rounded-e-lg sm:border-t sm:border-s-0 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700" onclick="removeEditBudgetRow(this)">X</button>
                    </div>
                `);

                initEditBudgetSelect(rows.lastElementChild.querySelector('.budget-account'));
                if (updateDuplicates) {
                    updateEditDuplicateConceptFields();
                }
                updateEditCompensationFromBudgets();
            };

            window.removeEditBudgetRow = function (button) {
                const rows = document.querySelectorAll('#editBudgetRows .budget-row');
                if (rows.length === 1) {
                    rows[0].querySelector('.budget-account').value = '';
                    rows[0].querySelector('.budget-amount').value = '';
                    rows[0].querySelector('.budget-concept').value = '';
                    updateEditDuplicateConceptFields();
                    updateEditCompensationFromBudgets();
                    return;
                }

                button.closest('.budget-row').remove();
                reindexEditBudgetRows();
                updateEditDuplicateConceptFields();
                updateEditCompensationFromBudgets();
            };

            function reindexEditBudgetRows() {
                document.querySelectorAll('#editBudgetRows .budget-row').forEach((row, index) => {
                    row.querySelector('.budget-account').name = `contract_budgets[${index}][chartAccount_id]`;
                    row.querySelector('.budget-amount').name = `contract_budgets[${index}][budget]`;
                    row.querySelector('.budget-concept').name = `contract_budgets[${index}][concept]`;
                });
            }

            function updateEditDuplicateConceptFields() {
                const rows = Array.from(document.querySelectorAll('#editBudgetRows .budget-row'));
                const selectedCounts = rows.reduce((counts, row) => {
                    const accountId = row.querySelector('.budget-account')?.value || '';
                    if (accountId) counts[accountId] = (counts[accountId] || 0) + 1;
                    return counts;
                }, {});

                rows.forEach(row => {
                    const accountId = row.querySelector('.budget-account')?.value || '';
                    const concept = row.querySelector('.budget-concept');
                    const isDuplicate = accountId && selectedCounts[accountId] > 1;

                    concept.disabled = !isDuplicate;
                    concept.placeholder = isDuplicate ? '{{ __('Concept') }}' : '';
                    concept.required = Boolean(isDuplicate);

                    if (!isDuplicate) {
                        concept.value = '';
                    }
                });
            }

            function initEditBudgetSelect(select) {
                if (!select || !window.HSSelect) return;

                select.setAttribute('data-hs-select', JSON.stringify(window.contractBudgetSelectConfig));
                new window.HSSelect(select);
            }

            function renderEditBudgets(budgets) {
                const rows = document.getElementById('editBudgetRows');
                rows.innerHTML = '';
                const contractBudgets = Array.isArray(budgets) && budgets.length ? budgets : [{}];
                contractBudgets.forEach((budget) => window.addEditBudgetRow(budget, false));
                updateEditDuplicateConceptFields();
            }

            function escapeContractHtml(str) {
                return String(str)
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function formatContractMoney(value) {
                return '$' + Number(value || 0).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            }

            function formatContractMoneyInput(value) {
                return Number(value || 0).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            }

            function updateEditCompensationFromBudgets() {
                const budgetTotal = Array.from(document.querySelectorAll('#editBudgetRows .budget-amount'))
                    .reduce((sum, input) => sum + parseContractMoneyInput(input.value), 0);

                const coTotal = Array.from(document.querySelectorAll('#editCOBudgetRows .co-budget-amount'))
                    .reduce((sum, input) => {
                        const str = input.value.trim();
                        const isNeg = str.startsWith('-');
                        const abs = parseContractMoneyInput(str.replace(/^-/, ''));
                        return sum + (isNeg ? -abs : abs);
                    }, 0);

                document.getElementById('compensation').value = formatContractMoneyInput(budgetTotal + coTotal);
            }

            function parseContractMoneyInput(value) {
                return Number(normalizeContractMoneyValue(value)) || 0;
            }

            function contractMoneyInputParts(value) {
                value = String(value || '').replace(/[^0-9,.]/g, '');

                if (!value) {
                    return { integerPart: '', decimalPart: '', hasDecimal: false };
                }

                const lastComma = value.lastIndexOf(',');
                const lastDot = value.lastIndexOf('.');
                const separatorIndex = Math.max(lastComma, lastDot);
                const separator = separatorIndex === -1 ? '' : value[separatorIndex];
                const separatorCount = (value.match(/[,.]/g) || []).length;
                const digitsAfterSeparator = separatorIndex === -1 ? 0 : value.length - separatorIndex - 1;
                const hasDecimal = separatorIndex !== -1
                    && (
                        value.endsWith(separator)
                        || lastComma !== -1 && lastDot !== -1
                        || separatorCount === 1 && digitsAfterSeparator <= 2
                    );

                if (!hasDecimal) {
                    return {
                        integerPart: value.replace(/[,.]/g, ''),
                        decimalPart: '',
                        hasDecimal: false,
                    };
                }

                return {
                    integerPart: value.slice(0, separatorIndex).replace(/[,.]/g, ''),
                    decimalPart: value.slice(separatorIndex + 1).replace(/[,.]/g, '').substring(0, 2),
                    hasDecimal: true,
                };
            }

            function formatContractMoneyInputWhileTyping(value) {
                const parts = contractMoneyInputParts(value);

                if (!parts.integerPart && !parts.hasDecimal) {
                    return '';
                }

                const integerPart = (parts.integerPart || '0')
                    .replace(/^0+(?=\d)/, '')
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                return parts.hasDecimal ? `${integerPart}.${parts.decimalPart}` : integerPart;
            }

            function sanitizeContractMoneyInput(value) {
                value = String(value || '').replace(/[^0-9,.]/g, '');
                const separatorIndex = value.search(/[,.]/);

                if (separatorIndex === -1) {
                    return value;
                }

                const integerPart = value.slice(0, separatorIndex).replace(/[,.]/g, '');
                const separator = value[separatorIndex];
                const decimalPart = value.slice(separatorIndex + 1).replace(/[,.]/g, '').substring(0, 2);

                return `${integerPart}${separator}${decimalPart}`;
            }

            function normalizeContractMoneyValue(value) {
                const parts = contractMoneyInputParts(value);
                const integerPart = parts.integerPart || '0';

                return parts.hasDecimal ? `${integerPart}.${parts.decimalPart}` : integerPart;
            }

            function normalizeContractSingleSeparatorMoney(value, separator) {
                const parts = value.split(separator);

                if (parts.length > 2) {
                    return value.replaceAll(separator, '');
                }

                const [integerPart, fractionPart] = parts;
                return `${integerPart}.${fractionPart.substring(0, 2)}`;
            }

            window.addEditCOBudgetRow = function (budget = {}, updateDuplicates = true) {
                const rows = document.getElementById('editCOBudgetRows');
                const index = rows.querySelectorAll('.budget-row').length;
                const selectedChartAccountId = String(budget.chartAccount_id ?? '');
                const options = window.contractChartAccountOptions
                    .map(account => {
                        const selected = String(account.id) === selectedChartAccountId ? 'selected' : '';
                        return `<option value="${escapeContractHtml(account.id)}" ${selected}>${escapeContractHtml(account.name)}</option>`;
                    })
                    .join('');

                rows.insertAdjacentHTML('beforeend', `
                    <div class="budget-row grid grid-cols-1 items-start">
                        <select name="change_order_budgets[${index}][chartAccount_id]" class="co-budget-account hidden">
                            <option value=""></option>${options}
                        </select>
                        <input type="text" name="change_order_budgets[${index}][concept]" value="${escapeContractHtml(budget.concept ?? '')}" class="co-budget-concept h-[46px] w-full rounded-none border border-t-0 border-gray-200 bg-white px-3 text-sm text-gray-800 focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:bg-white disabled:text-gray-800 sm:border-s-0 sm:border-t sm:border-e-0 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-200 dark:disabled:bg-neutral-700 dark:disabled:text-neutral-200" disabled>
                        <div class="budget-amount-wrap relative h-[46px]">
                            <input type="text" inputmode="text" name="change_order_budgets[${index}][budget]" value="${escapeContractHtml(formatEditCOMoneyInputWhileTyping(budget.budget ?? ''))}" class="co-budget-amount h-[46px] w-full rounded-none border border-t-0 border-gray-200 bg-white ps-9 pe-3 text-sm text-gray-800 focus:z-10 focus:border-blue-500 focus:ring-blue-500 sm:border-t dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-200" placeholder="0.00">
                            <div class="absolute inset-y-0 inset-s-0 flex items-center pointer-events-none ps-3">
                                <span class="text-gray-500 dark:text-neutral-400">$</span>
                            </div>
                        </div>
                        <button type="button" class="h-[46px] rounded-b-lg border border-t-0 border-gray-200 text-gray-700 hover:bg-gray-50 sm:rounded-s-none sm:rounded-e-lg sm:border-t sm:border-s-0 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-700" onclick="removeEditCOBudgetRow(this)">X</button>
                    </div>
                `);

                initEditCOBudgetSelect(rows.lastElementChild.querySelector('.co-budget-account'));
                if (updateDuplicates) {
                    updateEditCODuplicateConceptFields();
                }
            };

            window.removeEditCOBudgetRow = function (button) {
                const rows = document.querySelectorAll('#editCOBudgetRows .budget-row');
                if (rows.length <= 1) {
                    if (rows.length === 1) {
                        rows[0].querySelector('.co-budget-account').value = '';
                        rows[0].querySelector('.co-budget-amount').value = '';
                        rows[0].querySelector('.co-budget-concept').value = '';
                        updateEditCODuplicateConceptFields();
                    }
                    button.closest('.budget-row').remove();
                    reindexEditCOBudgetRows();
                    return;
                }
                button.closest('.budget-row').remove();
                reindexEditCOBudgetRows();
                updateEditCODuplicateConceptFields();
            };

            function reindexEditCOBudgetRows() {
                document.querySelectorAll('#editCOBudgetRows .budget-row').forEach((row, index) => {
                    row.querySelector('.co-budget-account').name = `change_order_budgets[${index}][chartAccount_id]`;
                    row.querySelector('.co-budget-amount').name = `change_order_budgets[${index}][budget]`;
                    row.querySelector('.co-budget-concept').name = `change_order_budgets[${index}][concept]`;
                });
            }

            function updateEditCODuplicateConceptFields() {
                const rows = Array.from(document.querySelectorAll('#editCOBudgetRows .budget-row'));
                const selectedCounts = rows.reduce((counts, row) => {
                    const accountId = row.querySelector('.co-budget-account')?.value || '';
                    if (accountId) counts[accountId] = (counts[accountId] || 0) + 1;
                    return counts;
                }, {});

                rows.forEach(row => {
                    const accountId = row.querySelector('.co-budget-account')?.value || '';
                    const concept = row.querySelector('.co-budget-concept');
                    const isDuplicate = accountId && selectedCounts[accountId] > 1;

                    concept.disabled = !isDuplicate;
                    concept.placeholder = isDuplicate ? '{{ __('Concept') }}' : '';
                    concept.required = Boolean(isDuplicate);

                    if (!isDuplicate) {
                        concept.value = '';
                    }
                });
            }

            function initEditCOBudgetSelect(select) {
                if (!select || !window.HSSelect) return;
                select.setAttribute('data-hs-select', JSON.stringify(window.contractBudgetSelectConfig));
                new window.HSSelect(select);
            }

            function renderEditCOBudgets(budgets) {
                const rows = document.getElementById('editCOBudgetRows');
                rows.innerHTML = '';
                if (Array.isArray(budgets) && budgets.length) {
                    budgets.forEach((budget) => window.addEditCOBudgetRow(budget, false));
                    updateEditCODuplicateConceptFields();
                }
            }

            function formatEditCOMoneyInputWhileTyping(value) {
                const str = String(value || '');
                const isNeg = str.trimStart().startsWith('-');
                const absStr = str.replace(/^-/, '');
                const formatted = formatContractMoneyInputWhileTyping(absStr);
                if (!formatted) return isNeg ? '-' : '';
                return isNeg ? '-' + formatted : formatted;
            }

            function normalizeEditCOMoneyValue(value) {
                const str = String(value || '');
                const isNeg = str.trimStart().startsWith('-');
                const abs = normalizeContractMoneyValue(str.replace(/^-/, ''));
                return isNeg ? '-' + abs : abs;
            }

            window.openEditModal = function (contract) {
                console.log(contract);
                if (window.HSOverlay) {
                    HSOverlay.autoInit();
                    HSOverlay.open('#edit-contract');
                }
                if (window.HSSelect) {
                    HSSelect.autoInit();
                }
                document.getElementById('name').value = contract.name;
                const projectId = window.lockedContractProjectId || contract.project_id || '';
                document.getElementById('project_id').value = projectId;
                renderEditBudgets(contract.contract_budgets ?? []);
                renderEditCOBudgets(contract.change_order_budgets ?? []);
                updateEditCompensationFromBudgets();
                HSSelect.getInstance('#project_id').setValue(projectId);
                window.editContractSubprojectSelect?.onProjectChange(projectId, contract.subproject || '');

                HSSelect.getInstance('#contractor_id').setValue(contract.contractor_id);
                document.getElementById('editContractForm').action = `/contracts/${contract.id}`;
                document.getElementById('deleteContractForm').action = `/contracts/${contract.id}`;
            };



            $(document).ready(function () {
                let table = initWorkflowDataTable('#contractsTable', '#hs-table-with-pagination-search');

                document.getElementById('editBudgetRows')?.addEventListener('input', function(event) {
                    if (event.target.classList.contains('budget-amount')) {
                        event.target.value = formatContractMoneyInputWhileTyping(event.target.value);
                        updateEditCompensationFromBudgets();
                    }
                });
                document.getElementById('editBudgetRows')?.addEventListener('change', function(event) {
                    if (event.target.classList.contains('budget-account')) {
                        updateEditDuplicateConceptFields();
                    }
                });
                document.getElementById('editCOBudgetRows')?.addEventListener('input', function(event) {
                    if (event.target.classList.contains('co-budget-amount')) {
                        event.target.value = formatEditCOMoneyInputWhileTyping(event.target.value);
                        updateEditCompensationFromBudgets();
                    }
                });
                document.getElementById('editCOBudgetRows')?.addEventListener('change', function(event) {
                    if (event.target.classList.contains('co-budget-account')) {
                        updateEditCODuplicateConceptFields();
                    }
                });

                $("#editContractForm").on("submit", function (e) {
                    e.preventDefault(); // evita reload

                    let form = $(this);
                    let action = form.attr("action");
                    updateEditCompensationFromBudgets();
                    const compensationInput = document.getElementById('compensation');
                    if (compensationInput) {
                        compensationInput.value = normalizeContractMoneyValue(compensationInput.value);
                    }
                    document.querySelectorAll('#editBudgetRows .budget-amount').forEach((budgetInput) => {
                        budgetInput.value = normalizeContractMoneyValue(budgetInput.value);
                    });
                    document.querySelectorAll('#editCOBudgetRows .co-budget-amount').forEach((budgetInput) => {
                        budgetInput.value = normalizeEditCOMoneyValue(budgetInput.value);
                    });
                    let data = form.serialize();

                    $("#formErrors").html("");
                    $.ajax({
                        url: action,
                        method: "POST", // 👈 en vez de PUT
                        data: data + "&_method=PUT",
                        success: function (response) {
                            HSOverlay.close('#edit-contract');
                            location.reload();
                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: {
                                    type: 'success',
                                    message: "{{ __("Updated :name", ['name' => __('Contract')])}}"
                                }
                            }));
                        },
                        error: function (xhr) {

                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let errorMessages = Object.values(errors)
                                    .map(e => e.join("<br>"))
                                    .join("<br>");
                                $("#formErrors").html(errorMessages);
                                HSOverlay.open('#edit-contract');
                            }
                        }
                    });
                });
            });
        </script>
    @endpush

</x-layouts.app>
