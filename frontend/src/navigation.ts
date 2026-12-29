import {
  LayoutDashboard, Users, ContactRound, UserRoundPlus, Columns3, Handshake,
  Package, FileText, ClipboardCheck, Receipt, CreditCard, NotebookText,
  ListTodo, CalendarDays, Video, Link, LifeBuoy, ShieldCheck, Smile,
  MessagesSquare, Mail, Bell, Workflow, ChartNoAxesCombined, Target, Trophy,
  HeartPulse, UserCog, Building2, Settings, Plug, ScrollText, Webhook,
  House, FileCheck, Files, UserRound, Wallet, Headset
} from 'lucide-vue-next'
import type { Component } from 'vue'

export interface NavigationItem { label: string; to: string; icon: Component }
export interface NavigationGroup { label: string; items: NavigationItem[] }

const staffItem = (label: string, path: string, icon: Component): NavigationItem => ({ label, to: '/staff/' + path, icon })
export const staffNavigation: NavigationGroup[] = [
  { label: 'Workspace', items: [
    staffItem('Dashboard', 'dashboard', LayoutDashboard), staffItem('Clients & Contacts', 'clients', Users),
    staffItem('Client 360°', 'client-360', ContactRound), staffItem('Leads', 'leads', UserRoundPlus),
    staffItem('Sales Pipeline', 'sales-pipeline', Columns3), staffItem('Deals', 'deals', Handshake)
  ] },
  { label: 'Commercial', items: [
    staffItem('Products & Services', 'products-services', Package), staffItem('Quotations', 'quotations', FileText),
    staffItem('Approvals', 'approvals', ClipboardCheck), staffItem('Invoices', 'invoices', Receipt),
    staffItem('Payments', 'payments', CreditCard), staffItem('Credit Notes', 'credit-notes', NotebookText)
  ] },
  { label: 'Work', items: [
    staffItem('Tasks', 'tasks', ListTodo), staffItem('Calendar', 'calendar', CalendarDays),
    staffItem('Meetings', 'meetings', Video), staffItem('Booking Links', 'booking-links', Link)
  ] },
  { label: 'Service', items: [
    staffItem('Support Tickets', 'support-tickets', LifeBuoy), staffItem('SLA Policies', 'sla-policies', ShieldCheck),
    staffItem('Satisfaction', 'satisfaction', Smile)
  ] },
  { label: 'Engagement', items: [
    staffItem('Communication', 'communication', MessagesSquare), staffItem('Email Templates', 'email-templates', Mail),
    staffItem('Notifications', 'notifications', Bell), staffItem('Automation', 'automation', Workflow)
  ] },
  { label: 'Insight', items: [
    staffItem('Reports & Analytics', 'reports-analytics', ChartNoAxesCombined), staffItem('Sales Targets', 'sales-targets', Target),
    staffItem('Leaderboards', 'leaderboards', Trophy), staffItem('Client Health', 'client-health', HeartPulse)
  ] },
  { label: 'Administration', items: [
    staffItem('Users & Roles', 'users-roles', UserCog), staffItem('Teams & Departments', 'teams-departments', Building2),
    staffItem('Company Settings', 'company-settings', Settings), staffItem('Integrations', 'integrations', Plug),
    staffItem('Audit Logs', 'audit-logs', ScrollText), staffItem('API & Webhooks', 'api-webhooks', Webhook)
  ] }
]

const portalItem = (label: string, path: string, icon: Component): NavigationItem => ({ label, to: '/portal' + (path ? '/' + path : ''), icon })
export const portalNavigation: NavigationItem[] = [
  portalItem('Portal Home', '', House), portalItem('Proposals', 'proposals', FileCheck),
  portalItem('Invoices', 'invoices', Receipt), portalItem('Statements', 'statements', Wallet),
  portalItem('Support', 'support', Headset), portalItem('Documents', 'documents', Files),
  portalItem('Profile', 'profile', UserRound)
]
