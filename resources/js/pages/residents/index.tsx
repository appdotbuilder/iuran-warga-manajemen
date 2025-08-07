import React from 'react';
import { AppShell } from '@/components/app-shell';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/react';

interface ResidentType {
    id: number;
    name: string;
}

interface User {
    id: number;
    name: string;
    email: string;
}

interface Resident {
    id: number;
    name: string;
    phone: string | null;
    address: string;
    house_number: string;
    is_active: boolean;
    resident_type: ResidentType;
    user: User | null;
    created_at: string;
}

interface PaginatedData {
    data: Resident[];
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

interface Props {
    residents: PaginatedData;
    [key: string]: unknown;
}

export default function ResidentsIndex({ residents }: Props) {
    return (
        <AppShell>
            <div className="space-y-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">
                            Data Warga 👥
                        </h1>
                        <p className="text-gray-600">
                            Kelola data warga RT dengan lengkap
                        </p>
                    </div>
                    <Link href="/residents/create">
                        <Button>
                            Tambah Warga
                        </Button>
                    </Link>
                </div>

                {/* Stats */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div className="bg-white p-4 rounded-lg shadow">
                        <div className="flex items-center">
                            <div className="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                <span className="text-white text-sm">👥</span>
                            </div>
                            <div>
                                <p className="text-sm text-gray-600">Total Warga</p>
                                <p className="text-xl font-bold">{residents.total}</p>
                            </div>
                        </div>
                    </div>
                    <div className="bg-white p-4 rounded-lg shadow">
                        <div className="flex items-center">
                            <div className="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                <span className="text-white text-sm">✅</span>
                            </div>
                            <div>
                                <p className="text-sm text-gray-600">Warga Aktif</p>
                                <p className="text-xl font-bold">
                                    {residents.data.filter(r => r.is_active).length}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div className="bg-white p-4 rounded-lg shadow">
                        <div className="flex items-center">
                            <div className="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                                <span className="text-white text-sm">🔗</span>
                            </div>
                            <div>
                                <p className="text-sm text-gray-600">Punya Akun</p>
                                <p className="text-xl font-bold">
                                    {residents.data.filter(r => r.user).length}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Table */}
                <div className="bg-white shadow rounded-lg overflow-hidden">
                    <table className="min-w-full divide-y divide-gray-200">
                        <thead className="bg-gray-50">
                            <tr>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Warga
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rumah
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jenis
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Akun
                                </th>
                                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody className="bg-white divide-y divide-gray-200">
                            {residents.data.map((resident) => (
                                <tr key={resident.id} className="hover:bg-gray-50">
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div className="text-sm font-medium text-gray-900">
                                                {resident.name}
                                            </div>
                                            {resident.phone && (
                                                <div className="text-sm text-gray-500">
                                                    📞 {resident.phone}
                                                </div>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <div className="text-sm font-medium text-gray-900">
                                            #{resident.house_number}
                                        </div>
                                        <div className="text-sm text-gray-500 max-w-xs truncate">
                                            {resident.address}
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <div className="text-sm text-gray-900">
                                            {resident.resident_type.name}
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <span className={`inline-flex px-2 py-1 text-xs font-semibold rounded-full ${
                                            resident.is_active 
                                                ? 'bg-green-100 text-green-800' 
                                                : 'bg-red-100 text-red-800'
                                        }`}>
                                            {resident.is_active ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        {resident.user ? (
                                            <div className="text-sm text-green-600">
                                                ✅ {resident.user.email}
                                            </div>
                                        ) : (
                                            <div className="text-sm text-gray-400">
                                                ❌ Belum ada akun
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <Link 
                                            href={`/residents/${resident.id}`}
                                            className="text-blue-600 hover:text-blue-900"
                                        >
                                            Lihat
                                        </Link>
                                        <Link 
                                            href={`/residents/${resident.id}/edit`}
                                            className="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Edit
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>

                    {residents.data.length === 0 && (
                        <div className="text-center py-12">
                            <div className="text-gray-400 text-4xl mb-4">👥</div>
                            <h3 className="text-lg font-medium text-gray-900 mb-1">
                                Belum ada data warga
                            </h3>
                            <p className="text-gray-500 mb-4">
                                Mulai tambahkan data warga RT Anda.
                            </p>
                            <Link href="/residents/create">
                                <Button>
                                    Tambah Warga Pertama
                                </Button>
                            </Link>
                        </div>
                    )}

                    {/* Pagination */}
                    {residents.last_page > 1 && (
                        <div className="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200">
                            <div className="flex-1 flex justify-between sm:hidden">
                                {residents.current_page > 1 && (
                                    <Link
                                        href={residents.links[residents.current_page - 1]?.url || '#'}
                                        className="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                                    >
                                        Previous
                                    </Link>
                                )}
                                {residents.current_page < residents.last_page && (
                                    <Link
                                        href={residents.links[residents.current_page + 1]?.url || '#'}
                                        className="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                                    >
                                        Next
                                    </Link>
                                )}
                            </div>
                            <div className="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p className="text-sm text-gray-700">
                                        Menampilkan {((residents.current_page - 1) * residents.per_page) + 1} hingga{' '}
                                        {Math.min(residents.current_page * residents.per_page, residents.total)} dari{' '}
                                        {residents.total} warga
                                    </p>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AppShell>
    );
}