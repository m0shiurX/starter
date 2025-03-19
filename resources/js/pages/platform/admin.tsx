import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { useState } from 'react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Administrators',
        href: '/dashboard',
    },
];

interface Admin {
    id: number;
    name: string;
    email: string;
    type?: string;
    roles: { name: string }[];
}

interface Role {
    id: number;
    name: string;
}

interface PaginatedResults {
    current_page: number;
    data: Admin[];
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number;
    total: number;
}

interface PageProps {
    results: PaginatedResults;
    roles: Role[];
}

export default function Dashboard({ results }: PageProps) {
    const [filter, setFilter] = useState('');

    const filteredData = results.data.filter(
        (admin) => admin.name.toLowerCase().includes(filter.toLowerCase()) || admin.email.toLowerCase().includes(filter.toLowerCase()),
    );

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Administrators" />
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
                <div className="flex items-center justify-between">
                    <h2 className="text-xl font-bold">Administrator List</h2>
                    <input
                        type="text"
                        placeholder="Filter by name or email"
                        value={filter}
                        onChange={(e) => setFilter(e.target.value)}
                        className="rounded border p-2"
                    />
                </div>

                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Name</TableHead>
                            <TableHead>Email</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead>Roles</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredData.length > 0 ? (
                            filteredData.map((admin) => (
                                <TableRow key={admin.id}>
                                    <TableCell>{admin.name}</TableCell>
                                    <TableCell>{admin.email}</TableCell>
                                    <TableCell>{admin.type || '-'}</TableCell>
                                    <TableCell>{admin.roles.map((role) => role.name).join(', ') || '-'}</TableCell>
                                </TableRow>
                            ))
                        ) : (
                            <TableRow>
                                <TableCell colSpan={4} className="text-center">
                                    No administrators found.
                                </TableCell>
                            </TableRow>
                        )}
                    </TableBody>
                </Table>

                {/* Pagination */}
                <div className="flex items-center justify-between">
                    <div className="text-sm text-gray-500">
                        Showing {results.from} to {results.to} of {results.total} entries
                    </div>
                    <div className="flex items-center gap-1">
                        {results.links.map((link, i) => {
                            // Skip prev/next buttons if we're rendering numerical pagination
                            if ((i === 0 || i === results.links.length - 1) && results.links.length > 3) {
                                return null;
                            }

                            return (
                                <Link
                                    key={i}
                                    href={link.url || '#'}
                                    className={`rounded border px-3 py-1 ${
                                        link.active ? 'bg-blue-500 text-white' : 'hover:bg-gray-100'
                                    } ${!link.url ? 'cursor-not-allowed opacity-50' : ''}`}
                                    preserveState
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            );
                        })}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
