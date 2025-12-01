{!! view_render_event('admin.leads.index.view_switcher.before') !!}

@php
    $user = auth()->user();
    $roleName = strtolower($user->role?->name);

    $pipelineRepo = app('agenticone\Lead\Repositories\PipelineRepository');

    if ($roleName === 'administrator'|| $roleName === 'admin-role') {
        // Admin → See all pipelines
        $pipelines = $pipelineRepo->all();
    } else {

        // Non-admin → Pipelines restricted by:
        // 1. Pipeline role
        // 2. OR Stage role inside pipeline
        $pipelines = $pipelineRepo->get()
            ->filter(function ($pipeline) use ($user) {

                // Condition 1: Pipeline assigned to user role
                if ($pipeline->role_id == $user->role_id) {
                    return true;
                }

                // Condition 2: Any stage role matches user role
                $stageMatch = $pipeline->stages()
                    ->where('role_id', $user->role_id)
                    ->exists();

                return $stageMatch;
            });
    }
@endphp


<div class="flex items-center gap-4 max-md:w-full max-md:!justify-between">

    <x-admin::dropdown>
        <x-slot:toggle>
            <button
                type="button"
                class="flex cursor-pointer items-center justify-between gap-x-2 rounded-md border bg-white px-2.5 py-[7px] text-gray-600 hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
            >
                <span class="whitespace-nowrap">
                    {{ $pipeline->name }}
                </span>

                <span class="icon-down-arrow text-2xl"></span>
            </button>
        </x-slot>

        <x-slot:content class="!p-0">

            <div class="px-3 py-2.5 text-xs text-gray-500 dark:text-gray-300">
                @lang('admin::app.leads.index.view-switcher.all-pipelines')
            </div>

            {{-- Filtered pipeline list --}}
            @foreach ($pipelines as $tempPipeline)
                <a
                    href="{{ route('admin.leads.index', [
                        'pipeline_id' => $tempPipeline->id,
                        'view_type'   => request('view_type')
                    ]) }}"
                    class="block px-3 py-2.5 pl-4 text-gray-600 hover:bg-gray-100 
                           dark:hover:bg-gray-950 dark:text-gray-300 
                           {{ $pipeline->id == $tempPipeline->id ? 'bg-gray-100 dark:bg-gray-950' : '' }}"
                >
                    {{ $tempPipeline->name }}
                </a>
            @endforeach

            {{-- Admin only: create pipeline --}}
            @if ($roleName === 'administrator')
                <a
                    href="{{ route('admin.settings.pipelines.create') }}"
                    target="_blank"
                    class="flex items-center justify-between border-t border-gray-300 
                           px-3 py-2.5 text-brandColor dark:border-gray-800"
                >
                    <span class="font-medium">
                        @lang('admin::app.leads.index.view-switcher.create-new-pipeline')
                    </span>
                </a>
            @endif

        </x-slot>
    </x-admin::dropdown>


    {{-- View Switcher --}}
    <div class="flex items-center gap-0.5">
        @if (request('view_type'))
            <a href="{{ route('admin.leads.index') }}" class="flex">
                <span class="icon-kanban p-2 text-2xl"></span>
            </a>
            <span class="icon-list rounded-md bg-gray-100 p-2 text-2xl dark:bg-gray-950"></span>
        @else
            <span class="icon-kanban rounded-md bg-white p-2 text-2xl dark:bg-gray-900"></span>
            <a href="{{ route('admin.leads.index', ['view_type' => 'table']) }}" class="flex">
                <span class="icon-list p-2 text-2xl"></span>
            </a>
        @endif
    </div>

</div>

{!! view_render_event('admin.leads.index.view_switcher.after') !!}