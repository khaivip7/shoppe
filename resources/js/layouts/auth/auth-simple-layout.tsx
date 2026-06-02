import { Link } from '@inertiajs/react';
import AppLogoIcon from '@/components/app-logo-icon';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div className="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-md">
                <div className="text-center">
                    <Link
                        href={home()}
                        className="inline-block"
                    >
                        <div className="flex items-center justify-center space-x-2">
                            <AppLogoIcon className="h-12 w-12 text-orange-500" />
                            <span className="text-3xl font-bold text-orange-500">Shoppe</span>
                        </div>
                    </Link>
                    <h2 className="mt-6 text-2xl font-bold text-gray-900">{title}</h2>
                    <p className="mt-2 text-sm text-gray-600">{description}</p>
                </div>
                {children}
            </div>
        </div>
    );
}
