<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { ref, watch } from "vue";

interface RecordItem {
    id: number;
    status: string;
    okpo: string;
    oked: string | null;
    business_address_flat: string | null;
    name: string;
    approved_at: string | null;
    send_id: string | null;
    send_date: string | null;
    subject_full_name: string | null;
    subject_short_name: string | null;
    organization_legal_form: string | null;
    ownership_form: string | null;
    tax_number: string | null;
    created_at: string;
}

const props = defineProps<{
    records: { data: RecordItem[]; links: any[] };
    filters: Record<string, any>;
}>();

const sidebarOpen = ref(true);
const selected: any = ref<RecordItem | null>(null);
const status = ref(props.filters.status ?? "");
const search = ref(props.filters.search ?? "");

watch([status, search], () => {
    router.get(
        route("records.index"),
        {
            status: status.value || undefined,
            search: search.value || undefined,
        },
        { preserveState: true, replace: true }
    );
});

function openRow(row: RecordItem) {
    selected.value = row;
}
</script>

<template>
    <Head title="Records" />
    <div class="min-h-screen bg-gray-50">
        <div class="border-b bg-white">
            <div
                class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between"
            >
                <div class="flex items-center gap-6">
                    <div class="h-6 w-6 rounded bg-amber-500"></div>
                    <nav class="flex items-center gap-6 text-sm text-gray-600">
                        <span class="font-medium text-gray-900">Records</span>
                        <span>Reports</span>
                    </nav>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-600">
                    <button class="rounded border px-3 py-1.5">EN</button>
                    <div class="flex items-center gap-2">
                        <div class="h-7 w-7 rounded-full bg-gray-200" />
                        <span>SBR Administrator</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-6 py-6">
            <h1 class="text-xl font-semibold text-gray-900">Records</h1>

            <div class="mt-4 grid grid-cols-12 gap-6">
                <!-- Filters sidebar -->
                <aside class="col-span-3">
                    <div class="rounded-lg border bg-white p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-gray-700"
                                >Filters</span
                            >
                            <div class="flex gap-2">
                                <button class="text-blue-600">Reset</button>
                                <button class="text-blue-600">Submit</button>
                            </div>
                        </div>

                        <div class="mt-4 space-y-4 text-sm">
                            <div class="flex items-center justify-between">
                                <span>Status</span>
                                <select
                                    v-model="status"
                                    class="rounded border px-2 py-1 text-sm"
                                >
                                    <option value="">Any</option>
                                    <option>Approved</option>
                                    <option>Pending</option>
                                    <option>Rejected</option>
                                </select>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Search</span>
                                <input
                                    v-model="search"
                                    class="rounded border px-2 py-1 text-sm"
                                    placeholder="Name or OKPO"
                                />
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Main table -->
                <section
                    class="col-span-6 overflow-hidden rounded-lg border bg-white"
                >
                    <div class="overflow-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead
                                class="bg-gray-50 text-xs uppercase text-gray-500"
                            >
                                <tr>
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Status</th>
                                    <th class="px-4 py-2">OKPO</th>
                                    <th class="px-4 py-2">OKED</th>
                                    <th class="px-4 py-2">
                                        Business address flat
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="row in props.records.data"
                                    :key="row.id"
                                    class="border-t hover:bg-gray-50 cursor-pointer"
                                    @click="openRow(row)"
                                >
                                    <td class="px-4 py-2 text-gray-600">
                                        {{ row.id }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span
                                            class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700"
                                            >{{ row.status }}</span
                                        >
                                    </td>
                                    <td class="px-4 py-2 text-blue-600">
                                        {{ row.okpo }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-600">
                                        {{ row.oked }}
                                    </td>
                                    <td
                                        class="px-4 py-2 text-gray-600 truncate max-w-[240px]"
                                    >
                                        {{ row.business_address_flat }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Details drawer -->
                <aside class="col-span-3" v-if="selected">
                    <div class="rounded-lg border bg-white">
                        <div class="border-b p-4">
                            <h2 class="text-sm font-semibold text-gray-900">
                                {{ selected.name }}
                            </h2>
                            <div class="mt-2">
                                <span
                                    class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700"
                                    >Approved</span
                                >
                            </div>
                        </div>
                        <div class="divide-y text-sm">
                            <div class="p-4">
                                <h3
                                    class="text-xs font-semibold uppercase text-gray-500"
                                >
                                    Identification
                                </h3>
                                <dl
                                    class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2"
                                >
                                    <dt class="text-gray-500">OKPO</dt>
                                    <dd>{{ selected.okpo }}</dd>
                                    <dt class="text-gray-500">Send ID</dt>
                                    <dd>{{ selected.send_id }}</dd>
                                    <dt class="text-gray-500">Send date</dt>
                                    <dd>
                                        {{ selected.send_date?.slice(0, 10) }}
                                    </dd>
                                    <dt class="text-gray-500">
                                        Subject full name
                                    </dt>
                                    <dd>{{ selected.subject_full_name }}</dd>
                                    <dt class="text-gray-500">
                                        Subject short name
                                    </dt>
                                    <dd>{{ selected.subject_short_name }}</dd>
                                    <dt class="text-gray-500">
                                        Organization Legal Form
                                    </dt>
                                    <dd>
                                        {{ selected.organization_legal_form }}
                                    </dd>
                                    <dt class="text-gray-500">
                                        Ownership form
                                    </dt>
                                    <dd>{{ selected.ownership_form }}</dd>
                                    <dt class="text-gray-500">Tax Number</dt>
                                    <dd>{{ selected.tax_number }}</dd>
                                    <dt class="text-gray-500">OKED</dt>
                                    <dd>{{ selected.oked }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</template>

<style scoped></style>


