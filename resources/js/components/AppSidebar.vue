<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    IconCalendarEvent,
    IconChartBar,
    IconChecks,
    IconFileText,
    IconLayoutDashboard,
    IconLayoutGrid,
    IconPhotoSpark,
    IconPlus,
    IconRepeat,
    IconTable,
    IconTrendingUp,
    IconUsers,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref } from 'vue';

import { index as postsIndex } from '@/actions/App/Http/Controllers/App/PostController';
import AppLogo from '@/components/AppLogo.vue';
import ChangelogCard from '@/components/changelog/ChangelogCard.vue';
import InviteMemberDialog from '@/components/members/InviteMemberDialog.vue';
import NavChannels from '@/components/NavChannels.vue';
import NavMain from '@/components/NavMain.vue';
import SidebarMascot from '@/components/SidebarMascot.vue';
import SidebarUserMenu from '@/components/SidebarUserMenu.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    useSidebar,
} from '@/components/ui/sidebar';
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useHasUnfinishedPost } from '@/composables/useComposerAutosave';
import { useConnectChannelDialog } from '@/composables/useConnectChannelDialog';
import { openPostComposer } from '@/composables/useGlobalPostComposer';
import { useWorkspaceAbilities } from '@/composables/useWorkspaceAbilities';
import { isNumber } from '@/lib/helpers';
import {
    calendar as allChannelsCalendar,
    insights,
    overview,
} from '@/routes/app';
import { index as approvals } from '@/routes/app/approvals';
import { index as images } from '@/routes/app/images';
import { performance as insightsPerformance } from '@/routes/app/insights';
import { index as repurposes } from '@/routes/app/repurposes';
import type { NavItem } from '@/types';

const page = usePage();
const currentWorkspace = computed(() => page.props.auth.currentWorkspace);

const { canCreatePost, canManageRepurposes, canManageAccounts, canManageTeam } =
    useWorkspaceAbilities();
const hasUnfinishedPost = useHasUnfinishedPost();
const { open: openConnectDialog } = useConnectChannelDialog();

const inviteMemberDialogOpen = ref(false);

const openInviteMemberDialog = (): void => {
    inviteMemberDialogOpen.value = true;
};

const { isMobile, state: sidebarState } = useSidebar();

/** Only for someone who approves here; the number shows while something waits. */
const approvalNavItems = computed<NavItem[]>(() => {
    const pending = page.props.pendingApprovals;

    if (!isNumber(pending)) {
        return [];
    }

    const item: NavItem = {
        title: trans('approvals.nav'),
        href: approvals.url(),
        icon: IconChecks,
    };

    if (pending === 0) {
        return [item];
    }

    return [{ ...item, count: pending, countTestId: 'nav-approvals-count' }];
});

/** Only where the image studio is connected to an AI. */
const imageNavItems = computed<NavItem[]>(() => {
    if (!page.props.imageStudioEnabled || !canCreatePost.value) {
        return [];
    }

    return [
        {
            title: trans('images.nav'),
            href: images.url(),
            icon: IconPhotoSpark,
        },
    ];
});

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: trans('overview.nav'),
        href: overview.url(),
        icon: IconLayoutDashboard,
    },
    {
        title: trans('content_plans.nav'),
        href: '/content-plans',
        icon: IconTable,
        activePattern: '/content-plans',
    },
    ...imageNavItems.value,
    ...approvalNavItems.value,
    {
        title: trans('sidebar.calendar'),
        href: allChannelsCalendar.url({ view: 'week' }),
        activePattern: allChannelsCalendar.url(),
        icon: IconCalendarEvent,
    },
    {
        title: trans('channels.insights'),
        href: insights.url(),
        icon: IconTrendingUp,
        excludeActive: [insightsPerformance.url()],
    },
    {
        title: trans('performance.nav'),
        href: insightsPerformance.url(),
        icon: IconChartBar,
    },
    ...(canManageRepurposes.value
        ? [
              {
                  title: trans('sidebar.repurposes'),
                  href: repurposes.url(),
                  icon: IconRepeat,
              },
          ]
        : []),
]);
</script>

<template>
    <Sidebar collapsible="icon">
        <SidebarHeader
            class="flex-row items-center justify-between gap-3 px-4 pt-4 pb-0 group-data-[collapsible=icon]:px-2.5"
        >
            <Link
                :href="postsIndex.url()"
                class="flex h-8 items-center rounded-md px-2 outline-hidden group-data-[collapsible=icon]:px-1 focus-visible:ring-2 focus-visible:ring-sidebar-ring"
                data-testid="sidebar-logo"
            >
                <span class="inline-flex group-data-[collapsible=icon]:hidden">
                    <AppLogo class="text-[23px]" />
                </span>
                <span class="hidden group-data-[collapsible=icon]:inline-flex">
                    <AppLogo variant="mark" class="text-[21px]" />
                </span>
            </Link>
        </SidebarHeader>

        <SidebarContent class="gap-0">
            <div
                v-if="currentWorkspace && canCreatePost"
                class="px-4 pt-4 pb-3 group-data-[collapsible=icon]:px-2.5"
            >
                <Tooltip :disabled="!hasUnfinishedPost">
                    <TooltipTrigger as-child>
                        <span class="flex w-full">
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <Button
                                        class="relative h-9 w-full justify-center gap-1.5 rounded-lg bg-primary-strong font-medium text-primary-strong-foreground group-data-[collapsible=icon]:size-8 group-data-[collapsible=icon]:px-0 hover:bg-primary-text-hover data-[state=open]:bg-primary-text-hover dark:hover:bg-primary dark:data-[state=open]:bg-primary"
                                        :aria-label="$t('sidebar.new')"
                                        data-testid="sidebar-new"
                                    >
                                        <IconPlus
                                            class="hidden size-4 group-data-[collapsible=icon]:block"
                                        />
                                        <span
                                            class="group-data-[collapsible=icon]:hidden"
                                            >{{ $t('sidebar.new') }}</span
                                        >
                                        <span
                                            v-if="hasUnfinishedPost"
                                            class="absolute -top-0.5 -right-0.5 size-2.5 rounded-full bg-warning ring-2 ring-sidebar"
                                            data-testid="sidebar-new-unfinished"
                                        />
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent
                                    class="w-72 p-1.5"
                                    align="start"
                                    :side="
                                        isMobile || sidebarState === 'expanded'
                                            ? 'bottom'
                                            : 'right'
                                    "
                                    :side-offset="4"
                                    data-testid="sidebar-new-menu"
                                >
                                    <DropdownMenuItem
                                        class="gap-3 p-2"
                                        data-testid="sidebar-new-post"
                                        @select="openPostComposer()"
                                    >
                                        <span
                                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-text-hover dark:bg-primary-strong dark:text-primary-strong-foreground"
                                            data-testid="sidebar-new-post-icon"
                                        >
                                            <IconFileText
                                                class="size-5 text-primary-text-hover dark:text-primary-strong-foreground"
                                            />
                                        </span>
                                        <span class="grid gap-0.5">
                                            <span
                                                class="text-sm font-semibold"
                                                >{{
                                                    $t('sidebar.new_menu.post')
                                                }}</span
                                            >
                                            <span
                                                class="text-xs font-normal text-muted-foreground"
                                                >{{
                                                    $t(
                                                        'sidebar.new_menu.post_description',
                                                    )
                                                }}</span
                                            >
                                        </span>
                                        <span
                                            v-if="hasUnfinishedPost"
                                            class="ms-auto size-2 shrink-0 rounded-full bg-warning"
                                            data-testid="sidebar-new-post-unfinished"
                                        >
                                            <span class="sr-only">{{
                                                $t('sidebar.unfinished_post')
                                            }}</span>
                                        </span>
                                    </DropdownMenuItem>
                                    <template
                                        v-if="
                                            canManageAccounts || canManageTeam
                                        "
                                    >
                                        <DropdownMenuSeparator />
                                        <DropdownMenuItem
                                            v-if="canManageAccounts"
                                            data-testid="sidebar-new-channel"
                                            @select="openConnectDialog()"
                                        >
                                            <IconLayoutGrid
                                                class="size-4 text-muted-foreground"
                                            />
                                            {{ $t('sidebar.new_menu.channel') }}
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canManageTeam"
                                            data-testid="sidebar-new-member"
                                            @select="openInviteMemberDialog"
                                        >
                                            <IconUsers
                                                class="size-4 text-muted-foreground"
                                            />
                                            {{ $t('sidebar.new_menu.member') }}
                                        </DropdownMenuItem>
                                    </template>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </span>
                    </TooltipTrigger>
                    <TooltipContent
                        side="top"
                        data-testid="sidebar-new-unfinished-tooltip"
                    >
                        {{ $t('sidebar.unfinished_post') }}
                    </TooltipContent>
                </Tooltip>
            </div>

            <NavMain v-if="currentWorkspace" :items="mainNavItems" />
            <NavChannels v-if="currentWorkspace" />
        </SidebarContent>
        <SidebarFooter class="gap-0 p-0">
            <ChangelogCard />
            <SidebarMascot />
            <SidebarUserMenu />
        </SidebarFooter>

        <InviteMemberDialog
            v-if="canManageTeam"
            v-model:open="inviteMemberDialogOpen"
        />
    </Sidebar>
</template>
