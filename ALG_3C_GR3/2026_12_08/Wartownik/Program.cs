class Program
{
    static void Main()
    {
        int[] tablica = { 1, 4, 5, 2, 12, 4, 3 };
    }
    static int Wyszukaj(int[] tab, int szukana)
    {
        int[] tabTmp = new int[tab.Length + 1];
        for (int i = 0; i < tab.Length; i++)
        {
            tabTmp[i] = tab[i];
        }
        tabTmp[tab.Length] = szukana;

        int j = 0;
        while (tabTmp[j] != szukana)
        {
            j++;
        }

        if (j == tab.Length)
        {
            return -1;
        }

        return j;
    }

    static int Wyszukiwanie2(int[] tab, int iloscElementow, int szukana)
    {
        tab[iloscElementow] = szukana;

        int i = 0;
        while (tab[i] != szukana)
        {
            i++;
        }

        if (i == iloscElementow) return -1;

        return i;
    }
}