import AppLogoIcon from './app-logo-icon';

export default function AppLogo() {
    return (
        <>
            <div className="flex justify-center items-center bg-sidebar-primary rounded-md text-sidebar-primary-foreground aspect-square size-8">
                <AppLogoIcon className="text-white dark:text-black size-5 fill-current" />
            </div>
            <div className="flex-1 grid ml-1 text-left text-sm">
                <span className="mb-0.5 font-semibold truncate leading-none">Saas Starter</span>
            </div>
        </>
    );
}
