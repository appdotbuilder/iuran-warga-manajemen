import React from 'react';
import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

interface Props {
    auth?: {
        user: {
            id: number;
            name: string;
            email: string;
        };
    };
    [key: string]: unknown;
}

export default function Welcome({ auth }: Props) {
    return (
        <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
            <div className="relative overflow-hidden">
                {/* Navigation */}
                <nav className="relative px-6 lg:px-8">
                    <div className="mx-auto max-w-7xl">
                        <div className="flex h-16 items-center justify-between">
                            <div className="flex items-center">
                                <div className="flex aspect-square size-8 items-center justify-center rounded-md bg-blue-600 text-white font-bold">
                                    🏘️
                                </div>
                                <span className="ml-3 text-xl font-bold text-gray-900">
                                    SiIuranRT
                                </span>
                            </div>
                            <div className="flex items-center space-x-4">
                                {auth?.user ? (
                                    <Link
                                        href="/dashboard"
                                        className="text-sm font-medium text-gray-700 hover:text-gray-900"
                                    >
                                        Dashboard
                                    </Link>
                                ) : (
                                    <>
                                        <Link
                                            href="/login"
                                            className="text-sm font-medium text-gray-700 hover:text-gray-900"
                                        >
                                            Login
                                        </Link>
                                        <Link href="/register">
                                            <Button>Daftar</Button>
                                        </Link>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </nav>

                {/* Hero Section */}
                <div className="relative px-6 lg:px-8">
                    <div className="mx-auto max-w-4xl py-32 sm:py-48">
                        <div className="text-center">
                            <h1 className="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                                🏘️ Sistem Informasi Iuran RT
                            </h1>
                            <p className="mt-6 text-lg leading-8 text-gray-600 max-w-2xl mx-auto">
                                Kelola pembayaran iuran warga RT dengan mudah dan terorganisir. 
                                Dari data warga hingga laporan keuangan, semua dalam satu platform.
                            </p>
                            <div className="mt-10 flex items-center justify-center gap-x-6">
                                {auth?.user ? (
                                    <Link href="/dashboard">
                                        <Button size="lg" className="px-8">
                                            Buka Dashboard
                                        </Button>
                                    </Link>
                                ) : (
                                    <>
                                        <Link href="/register">
                                            <Button size="lg" className="px-8">
                                                Mulai Sekarang
                                            </Button>
                                        </Link>
                                        <Link href="/login">
                                            <Button variant="outline" size="lg" className="px-8">
                                                Login
                                            </Button>
                                        </Link>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Features Section */}
                <div className="mx-auto max-w-7xl px-6 lg:px-8">
                    <div className="mx-auto max-w-2xl text-center">
                        <h2 className="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            Fitur Lengkap untuk Manajemen RT
                        </h2>
                        <p className="mt-2 text-lg leading-8 text-gray-600">
                            Semua yang Anda butuhkan untuk mengelola keuangan dan administrasi RT
                        </p>
                    </div>
                    
                    <div className="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-none">
                        <dl className="grid max-w-xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-4">
                            <div className="flex flex-col items-center text-center">
                                <div className="mb-6 flex h-16 w-16 items-center justify-center rounded-lg bg-blue-600 text-white text-2xl">
                                    👥
                                </div>
                                <dt className="text-base font-semibold leading-7 text-gray-900">
                                    Data Warga
                                </dt>
                                <dd className="mt-1 text-base leading-7 text-gray-600">
                                    Kelola data lengkap warga RT dengan sistem yang terorganisir
                                </dd>
                            </div>
                            
                            <div className="flex flex-col items-center text-center">
                                <div className="mb-6 flex h-16 w-16 items-center justify-center rounded-lg bg-green-600 text-white text-2xl">
                                    💰
                                </div>
                                <dt className="text-base font-semibold leading-7 text-gray-900">
                                    Pembayaran Iuran
                                </dt>
                                <dd className="mt-1 text-base leading-7 text-gray-600">
                                    Catat pembayaran iuran dengan metode tunai atau transfer
                                </dd>
                            </div>
                            
                            <div className="flex flex-col items-center text-center">
                                <div className="mb-6 flex h-16 w-16 items-center justify-center rounded-lg bg-purple-600 text-white text-2xl">
                                    📊
                                </div>
                                <dt className="text-base font-semibold leading-7 text-gray-900">
                                    Arus Kas
                                </dt>
                                <dd className="mt-1 text-base leading-7 text-gray-600">
                                    Pantau pemasukan dan pengeluaran kas RT secara real-time
                                </dd>
                            </div>
                            
                            <div className="flex flex-col items-center text-center">
                                <div className="mb-6 flex h-16 w-16 items-center justify-center rounded-lg bg-red-600 text-white text-2xl">
                                    📈
                                </div>
                                <dt className="text-base font-semibold leading-7 text-gray-900">
                                    Laporan
                                </dt>
                                <dd className="mt-1 text-base leading-7 text-gray-600">
                                    Laporan lengkap pembayaran dan keuangan RT per periode
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {/* CTA Section */}
                <div className="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8">
                    <div className="mx-auto max-w-2xl text-center">
                        <h2 className="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            Siap memulai pengelolaan RT yang lebih baik?
                        </h2>
                        <p className="mx-auto mt-6 max-w-xl text-lg leading-8 text-gray-600">
                            Bergabunglah dengan sistem yang dirancang khusus untuk kebutuhan 
                            administrasi dan keuangan RT modern.
                        </p>
                        <div className="mt-10 flex items-center justify-center gap-x-6">
                            {!auth?.user && (
                                <>
                                    <Link href="/register">
                                        <Button size="lg" className="px-8">
                                            Daftar Gratis
                                        </Button>
                                    </Link>
                                    <Link
                                        href="/login"
                                        className="text-sm font-semibold leading-6 text-gray-900"
                                    >
                                        Sudah punya akun? Login <span aria-hidden="true">→</span>
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}