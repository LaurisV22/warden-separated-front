import { TabNavigation as TabNavigationComponent } from '@/components/TabNavigation';

type Props = {
    corporateId: string;
    currentTab: 'general-info' | 'business-info' | 'representatives' | 'major-shareholders' | 'ubo';
};

export function QuestionnaireTabNavigation({ corporateId, currentTab }: Props) {
    const tabs = [
        {
            name: 'General Info',
            href: `/corporates/${corporateId}/questionnaire`,
            current: currentTab === 'general-info',
        },
        {
            name: 'Representatives',
            href: `/corporates/${corporateId}/questionnaire/representatives`,
            current: currentTab === 'representatives',
        },
        {
            name: 'Business Info',
            href: `/corporates/${corporateId}/questionnaire/business-info`,
            current: currentTab === 'business-info',
        },
        {
            name: 'Major Shareholders',
            href: `/corporates/${corporateId}/questionnaire/major-shareholders`,
            current: currentTab === 'major-shareholders',
        },
        {
            name: 'UBO',
            href: `/corporates/${corporateId}/questionnaire/ubo`,
            current: currentTab === 'ubo',
        },
    ];

    return <TabNavigationComponent items={tabs} className="-mt-4" />;
}
