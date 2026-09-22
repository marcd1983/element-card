<div class="card $AlignmentClass" style="color:{$TextColor};<% if $BackgroundColor %>background-color:#{$BackgroundColor};<% end_if %>">
<% if $Image %>
    <div class="zoom-container">
        <% if $Links.Exists %><a href="{$Links.First.URL}" <% if $Links.First.OpenInNew %>target="_blank" rel="noopener noreferrer"<% end_if %>><% end_if %>
            <% include ResponsiveImage Image=$Image.FocusFill(600,600), Alt=$Image.Title, CSSClass="zoom" %>
        <% if $Links.Exists %></a><% end_if %>
    </div>
<% end_if %>
    <div class="card-section">
        <%-- <% if $Title && $ShowTitle %><$TitleTag class="element__title $TitleSizeClass">$Title</$TitleTag><% end_if %> --%>
        <% if $Title && $ShowTitle %><h3 class="card-title element__title $TitleSizeClass">$Title</h3><% end_if %>
        <% if $Content %>$Content<% end_if %>                    
        <% if $Links.Exists %>
            <div class="button-group">
            <% loop $Links %>
                <a class="button $CssClass $ExtraClass"<% if $ModalTarget %> data-remodal-target="$ModalTarget"<% else %> href="$URL"<% end_if %><% if $OpenInNew %> target="_blank" rel="noopener noreferrer"<% end_if %>>$Title.XML</a>
            <% end_loop %>
            </div>
        <% end_if %> 
    </div>
</div>