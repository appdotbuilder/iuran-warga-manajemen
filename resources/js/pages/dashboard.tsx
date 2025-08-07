import React from 'react';
import { AppShell } from '@/components/app-shell';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/react';

interface Stats {
    total_residents: number;
    total_payments_this_month: number;
    total_income_this_month: number;
    total_expense_this_month: number;
}

interface Payment {
    id: number;
    amount: string;
    method: string;
    period: string;
    payment_date: string;
    resident: {
        name: string;
        house_number: string;
    };
    payment_category: {
        name: string;
    };
}

interface CashFlow {
    id: number;
    amount: string;
    description: string;
    transaction_date: string;
    cash_flow_category: {
        name: string;
        type: string;
    };
}

interface PersonalData {
    resident: {
        name: string;
        house_number: string;
        resident_type: {
            name: string;
        };
    };
    recent_payments: Payment[];
    unpaid_categories: Array<{
        id: number;
        name: string;
        amount: string;
    }>;
}

interface Props {
    stats: Stats;
    recentPayments: Payment[];
    recentCashFlows: CashFlow[];
    personalData: PersonalData | null;
    userRole: string;
    [key: string]: unknown;
}

export default function Dashboard({ stats, recentPayments, recentCashFlows, personalData, userRole }: Props) {
    const currentMonth = new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    const netIncome = parseFloat(stats.total_income_this_month.toString()) - parseFloat(stats.total_expense_this_month.toString());

    return (
        <AppShell>
            <div className="space-y-6">
                {/* Header */}
                <div>
                    <h1 className="text-2xl font-bold text-gray-900">
                        Dashboard SiIuranRT 🏘️
                    </h1>
                    <p className="text-gray-600">
                        {userRole === 'admin' && 'Panel Administrator - Akses penuh sistem'}
                        {userRole === 'treasurer' && 'Panel Bendahara - Kelola transaksi dan laporan'}
                        {userRole === 'resident' && 'Dashboard Warga - Lihat informasi pribadi dan RT'}
                    </p>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div className="bg-white overflow-hidden shadow rounded-lg">
                        <div className="p-5">
                            <div className="flex items-center">
                                <div className="flex-shrink-0">
                                    <div className="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                        <span className="text-white text-sm">👥</span>
                                    </div>
                                </div>
                                <div className="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt className="text-sm font-medium text-gray-500 truncate">
                                            Total Warga
                                        </dt>
                                        <dd className="text-lg font-medium text-gray-900">
                                            {stats.total_residents}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white overflow-hidden shadow rounded-lg">
                        <div className="p-5">
                            <div className="flex items-center">
                                <div className="flex-shrink-0">
                                    <div className="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                        <span className="text-white text-sm">💰</span>
                                    </div>
                                </div>
                                <div className="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt className="text-sm font-medium text-gray-500 truncate">
                                            Pembayaran {currentMonth}
                                        </dt>
                                        <dd className="text-lg font-medium text-gray-900">
                                            {stats.total_payments_this_month}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white overflow-hidden shadow rounded-lg">
                        <div className="p-5">
                            <div className="flex items-center">
                                <div className="flex-shrink-0">
                                    <div className="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                        <span className="text-white text-sm">📈</span>
                                    </div>
                                </div>
                                <div className="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt className="text-sm font-medium text-gray-500 truncate">
                                            Pemasukan {currentMonth}
                                        </dt>
                                        <dd className="text-lg font-medium text-gray-900">
                                            Rp {parseFloat(stats.total_income_this_month.toString()).toLocaleString('id-ID')}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white overflow-hidden shadow rounded-lg">
                        <div className="p-5">
                            <div className="flex items-center">
                                <div className="flex-shrink-0">
                                    <div className={`w-8 h-8 ${netIncome >= 0 ? 'bg-green-500' : 'bg-red-500'} rounded-full flex items-center justify-center`}>
                                        <span className="text-white text-sm">💵</span>
                                    </div>
                                </div>
                                <div className="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt className="text-sm font-medium text-gray-500 truncate">
                                            Saldo Bersih {currentMonth}
                                        </dt>
                                        <dd className={`text-lg font-medium ${netIncome >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                                            Rp {netIncome.toLocaleString('id-ID')}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Personal Data for Residents */}
                {personalData && userRole === 'resident' && (
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div className="bg-white shadow rounded-lg">
                            <div className="px-4 py-5 sm:px-6">
                                <h3 className="text-lg leading-6 font-medium text-gray-900">
                                    Data Pribadi 👤
                                </h3>
                            </div>
                            <div className="px-4 py-5 sm:px-6">
                                <dl className="grid grid-cols-1 gap-x-4 gap-y-4">
                                    <div>
                                        <dt className="text-sm font-medium text-gray-500">Nama</dt>
                                        <dd className="mt-1 text-sm text-gray-900">{personalData.resident.name}</dd>
                                    </div>
                                    <div>
                                        <dt className="text-sm font-medium text-gray-500">Nomor Rumah</dt>
                                        <dd className="mt-1 text-sm text-gray-900">{personalData.resident.house_number}</dd>
                                    </div>
                                    <div>
                                        <dt className="text-sm font-medium text-gray-500">Jenis Warga</dt>
                                        <dd className="mt-1 text-sm text-gray-900">{personalData.resident.resident_type.name}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <div className="bg-white shadow rounded-lg">
                            <div className="px-4 py-5 sm:px-6">
                                <h3 className="text-lg leading-6 font-medium text-gray-900">
                                    Status Iuran {currentMonth} ⚠️
                                </h3>
                            </div>
                            <div className="px-4 py-5 sm:px-6">
                                {personalData.unpaid_categories.length > 0 ? (
                                    <div className="space-y-2">
                                        <p className="text-sm text-red-600 font-medium">
                                            Belum dibayar ({personalData.unpaid_categories.length} kategori):
                                        </p>
                                        {personalData.unpaid_categories.map((category) => (
                                            <div key={category.id} className="flex justify-between text-sm">
                                                <span>{category.name}</span>
                                                <span className="font-medium">Rp {parseFloat(category.amount).toLocaleString('id-ID')}</span>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <p className="text-sm text-green-600 font-medium">
                                        ✅ Semua iuran sudah dibayar
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {/* Recent Activities for Admin/Treasurer */}
                {(userRole === 'admin' || userRole === 'treasurer') && (
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div className="bg-white shadow rounded-lg">
                            <div className="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 className="text-lg leading-6 font-medium text-gray-900">
                                    Pembayaran Terbaru 💰
                                </h3>
                            </div>
                            <div className="px-4 py-5 sm:px-6">
                                {recentPayments.length > 0 ? (
                                    <div className="space-y-4">
                                        {recentPayments.map((payment) => (
                                            <div key={payment.id} className="flex justify-between items-center">
                                                <div>
                                                    <p className="text-sm font-medium text-gray-900">
                                                        {payment.resident.name} ({payment.resident.house_number})
                                                    </p>
                                                    <p className="text-xs text-gray-500">
                                                        {payment.payment_category.name} - {payment.period}
                                                    </p>
                                                </div>
                                                <div className="text-right">
                                                    <p className="text-sm font-medium text-gray-900">
                                                        Rp {parseFloat(payment.amount).toLocaleString('id-ID')}
                                                    </p>
                                                    <p className="text-xs text-gray-500">
                                                        {payment.method === 'cash' ? 'Tunai' : 'Transfer'}
                                                    </p>
                                                </div>
                                            </div>
                                        ))}
                                        <div className="pt-2">
                                            <Link href="/payments">
                                                <Button variant="outline" size="sm" className="w-full">
                                                    Lihat Semua Pembayaran
                                                </Button>
                                            </Link>
                                        </div>
                                    </div>
                                ) : (
                                    <p className="text-gray-500 text-sm">Belum ada pembayaran</p>
                                )}
                            </div>
                        </div>

                        <div className="bg-white shadow rounded-lg">
                            <div className="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 className="text-lg leading-6 font-medium text-gray-900">
                                    Arus Kas Terbaru 📊
                                </h3>
                            </div>
                            <div className="px-4 py-5 sm:px-6">
                                {recentCashFlows.length > 0 ? (
                                    <div className="space-y-4">
                                        {recentCashFlows.map((cashFlow) => (
                                            <div key={cashFlow.id} className="flex justify-between items-center">
                                                <div>
                                                    <p className="text-sm font-medium text-gray-900">
                                                        {cashFlow.description}
                                                    </p>
                                                    <p className="text-xs text-gray-500">
                                                        {cashFlow.cash_flow_category.name}
                                                    </p>
                                                </div>
                                                <div className="text-right">
                                                    <p className={`text-sm font-medium ${
                                                        cashFlow.cash_flow_category.type === 'income' 
                                                            ? 'text-green-600' 
                                                            : 'text-red-600'
                                                    }`}>
                                                        {cashFlow.cash_flow_category.type === 'income' ? '+' : '-'}
                                                        Rp {parseFloat(cashFlow.amount).toLocaleString('id-ID')}
                                                    </p>
                                                    <p className="text-xs text-gray-500">
                                                        {new Date(cashFlow.transaction_date).toLocaleDateString('id-ID')}
                                                    </p>
                                                </div>
                                            </div>
                                        ))}
                                        <div className="pt-2">
                                            <Link href="/cash-flows">
                                                <Button variant="outline" size="sm" className="w-full">
                                                    Lihat Semua Arus Kas
                                                </Button>
                                            </Link>
                                        </div>
                                    </div>
                                ) : (
                                    <p className="text-gray-500 text-sm">Belum ada transaksi arus kas</p>
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {/* Quick Actions */}
                {(userRole === 'admin' || userRole === 'treasurer') && (
                    <div className="bg-white shadow rounded-lg">
                        <div className="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 className="text-lg leading-6 font-medium text-gray-900">
                                Aksi Cepat 🚀
                            </h3>
                        </div>
                        <div className="px-4 py-5 sm:px-6">
                            <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <Link href="/residents/create">
                                    <Button variant="outline" className="w-full">
                                        Tambah Warga
                                    </Button>
                                </Link>
                                <Link href="/payments/create">
                                    <Button variant="outline" className="w-full">
                                        Catat Pembayaran
                                    </Button>
                                </Link>
                                <Link href="/cash-flows/create">
                                    <Button variant="outline" className="w-full">
                                        Catat Arus Kas
                                    </Button>
                                </Link>
                                <Link href="/reports">
                                    <Button variant="outline" className="w-full">
                                        Lihat Laporan
                                    </Button>
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </AppShell>
    );
}